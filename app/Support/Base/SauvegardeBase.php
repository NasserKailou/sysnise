<?php

namespace App\Support\Base;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Symfony\Component\Process\ExecutableFinder;
use Symfony\Component\Process\Process;

/**
 * Sauvegarde, restauration et réinitialisation de la base PostgreSQL.
 *
 * Les fichiers .dump (format « custom » de pg_dump) sont rangés hors du dossier public.
 * Toute opération destructrice est précédée d'une sauvegarde automatique.
 */
class SauvegardeBase
{
    private const MOTIF_NOM = '/^[A-Za-z0-9_-]+\.dump$/';

    /** Jamais vidées : comptes, droits et fonctionnement de l'application. */
    private const TOUJOURS_CONSERVEES = [
        'users', 'roles', 'role_user', 'permissions', 'permission_role', 'route_permissions', 'api_tokens',
        'institution_tutelles', // les comptes y sont rattachés
        'migrations', 'sessions', 'cache', 'cache_locks', 'password_reset_tokens',
    ];

    /** Référentiels, conservés sauf réinitialisation complète. */
    private const REFERENTIELS = [
        'evaluation_grilles', 'evaluation_classes', 'evaluation_rubriques', 'evaluation_criteres', 'evaluation_modalites',
        'bailleurs', 'categorie_depenses', 'commentaire_valeur_indicateurs', 'desagregations', 'devises', 'etudes',
        'nature_donnees', 'nature_financements', 'periodes', 'population_cibles', 'priorites', 'secteurs',
        'source_financements', 'source_indicateurs', 'statut_activites', 'statut_budgets', 'statut_financements',
        'statut_montant_financements', 'statut_produits', 'statut_projets', 'type_activites',
        'type_cadre_developpements', 'type_desagregations', 'type_indicateurs', 'type_produits',
        'unite_indicateurs', 'zones',
    ];

    public function dossier(): string
    {
        $dossier = storage_path('app/private/sauvegardes');
        if (! is_dir($dossier) && ! mkdir($dossier, 0700, true) && ! is_dir($dossier)) {
            throw new RuntimeException('Impossible de créer le dossier des sauvegardes.');
        }

        return $dossier;
    }

    /** @return list<array{nom:string,taille:int,date:int}> la plus récente en premier */
    public function liste(): array
    {
        $fichiers = array_map(
            fn (string $f) => ['nom' => basename($f), 'taille' => filesize($f), 'date' => filemtime($f)],
            glob($this->dossier().'/*.dump') ?: [],
        );
        usort($fichiers, fn ($a, $b) => [$b['date'], $b['nom']] <=> [$a['date'], $a['nom']]);

        return $fichiers;
    }

    /** Chemin d'une sauvegarde existante ; refuse tout nom qui sortirait du dossier. */
    public function chemin(string $nom): string
    {
        $chemin = $this->dossier().'/'.$nom;
        if (! preg_match(self::MOTIF_NOM, $nom) || ! is_file($chemin)) {
            throw new RuntimeException('Sauvegarde introuvable.');
        }

        return $chemin;
    }

    public function sauvegarder(string $motif = 'manuelle'): string
    {
        $nom = sprintf('sysnise_%s_%s_%s.dump', date('Ymd_His'), $motif, bin2hex(random_bytes(2)));
        $chemin = $this->dossier().'/'.$nom;

        try {
            $this->executer('pg_dump', ['--format=custom', '--no-owner', '--no-privileges', '--file='.$chemin, $this->connexion()['database']]);
        } catch (RuntimeException $e) {
            @unlink($chemin);
            throw $e;
        }

        return $nom;
    }

    /** Vérifie qu'un fichier est bien une sauvegarde de SysNISE. */
    public function verifier(string $chemin): void
    {
        if (file_get_contents($chemin, false, null, 0, 5) !== 'PGDMP') {
            throw new RuntimeException('Ce fichier n’est pas une sauvegarde SysNISE (.dump).');
        }
        $contenu = $this->executer('pg_restore', ['--list', $chemin], false);
        foreach (['users', 'cadre_logiques', 'indicateurs'] as $table) {
            if (! preg_match('/TABLE public '.$table.' /', $contenu)) {
                throw new RuntimeException("Sauvegarde incomplète : la table « $table » est absente.");
            }
        }
    }

    /**
     * Remplace la base par le contenu d'une sauvegarde, en une seule transaction :
     * en cas d'erreur, la base reste telle qu'elle était.
     *
     * @return string nom de la sauvegarde de sécurité prise avant
     */
    public function restaurer(string $nom): string
    {
        return $this->exclusif(function () use ($nom) {
            $chemin = $this->chemin($nom);
            $this->verifier($chemin);
            $securite = $this->sauvegarder('avant_restauration');

            DB::disconnect(); // sinon pg_restore attendrait la fin de notre propre connexion
            $this->executer('pg_restore', [
                '--clean', '--if-exists', '--no-owner', '--no-privileges', '--single-transaction', '--exit-on-error',
                '--dbname='.$this->connexion()['database'], $chemin,
            ]);
            DB::reconnect();

            // Une sauvegarde ancienne est remise au niveau de l'application
            Artisan::call('migrate', ['--force' => true]);
            Artisan::call('access:sync');
            Cache::flush();

            return $securite;
        });
    }

    /**
     * Efface définitivement les données métier (suppression PHYSIQUE, volontaire).
     *
     * @return string nom de la sauvegarde de sécurité prise avant
     */
    public function vider(bool $avecReferentiels): string
    {
        return $this->exclusif(function () use ($avecReferentiels) {
            $securite = $this->sauvegarder('avant_reinitialisation');
            $tables = $this->tablesAVider($avecReferentiels);

            // Sans CASCADE : si une table conservée dépendait d'une table vidée, rien n'est effacé
            DB::transaction(fn () => DB::statement(
                'TRUNCATE TABLE '.implode(', ', array_map(fn ($t) => '"'.$t.'"', $tables)).' RESTART IDENTITY'
            ));
            Cache::flush();

            return $securite;
        });
    }

    /** @return list<string> */
    public function tablesAVider(bool $avecReferentiels): array
    {
        $toutes = array_column(DB::select(
            "SELECT tablename FROM pg_tables WHERE schemaname = current_schema() ORDER BY tablename"
        ), 'tablename');

        $conservees = $avecReferentiels
            ? self::TOUJOURS_CONSERVEES
            : array_merge(self::TOUJOURS_CONSERVEES, self::REFERENTIELS);

        return array_values(array_diff($toutes, $conservees));
    }

    /** Une seule opération destructrice à la fois (verrou fichier : il survit à la restauration). */
    private function exclusif(callable $operation): string
    {
        set_time_limit(0);
        ignore_user_abort(true);
        $verrou = fopen($this->dossier().'/.verrou', 'c');
        if (! $verrou || ! flock($verrou, LOCK_EX | LOCK_NB)) {
            throw new RuntimeException('Une autre opération sur la base est en cours.');
        }
        try {
            return $operation();
        } finally {
            flock($verrou, LOCK_UN);
            fclose($verrou);
        }
    }

    private function connexion(): array
    {
        $connexion = DB::connection()->getConfig();
        if (($connexion['driver'] ?? null) !== 'pgsql') {
            throw new RuntimeException('La sauvegarde n’est disponible qu’avec PostgreSQL.');
        }

        return $connexion;
    }

    /** Emplacement de pg_dump / pg_restore : SYSNISE_PG_BIN, installation Windows ou PATH. */
    private function programme(string $nom): string
    {
        $suffixe = PHP_OS_FAMILY === 'Windows' ? '.exe' : '';

        if ($dossier = config('sysnise.pg_bin')) {
            $chemin = rtrim($dossier, '/\\').DIRECTORY_SEPARATOR.$nom.$suffixe;
            if (is_file($chemin)) {
                return $chemin;
            }
            throw new RuntimeException("$nom introuvable dans SYSNISE_PG_BIN ($dossier).");
        }
        if (PHP_OS_FAMILY === 'Windows') {
            $trouves = glob('C:/Program Files/PostgreSQL/*/bin/'.$nom.'.exe') ?: [];
            natsort($trouves);
            if ($trouves) {
                return end($trouves); // la version la plus récente
            }
        }

        return (new ExecutableFinder)->find($nom)
            ?? throw new RuntimeException("$nom introuvable. Indiquez le dossier bin de PostgreSQL dans .env : SYSNISE_PG_BIN=...");
    }

    private function executer(string $programme, array $arguments, bool $serveur = true): string
    {
        $env = [];
        if ($serveur) {
            $c = $this->connexion();
            $env = [
                'PGHOST' => (string) (is_array($c['host'] ?? null) ? $c['host'][0] : ($c['host'] ?? '127.0.0.1')),
                'PGPORT' => (string) ($c['port'] ?? 5432),
                'PGUSER' => (string) $c['username'],
                'PGPASSWORD' => (string) ($c['password'] ?? ''), // jamais sur la ligne de commande
            ];
        }
        if (PHP_OS_FAMILY === 'Windows') {
            // « php artisan serve » ne transmet pas cette variable, indispensable au réseau
            $env['SystemRoot'] = getenv('SystemRoot') ?: 'C:\\Windows';
        }

        $processus = new Process(array_merge([$this->programme($programme)], $arguments), null, $env, null, null);
        $processus->run();

        if (! $processus->isSuccessful()) {
            throw new RuntimeException("$programme a échoué : ".mb_substr(trim(mb_scrub($processus->getErrorOutput())), 0, 600));
        }

        return $processus->getOutput();
    }
}
