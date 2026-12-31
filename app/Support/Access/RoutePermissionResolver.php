<?php

namespace App\Support\Access;

/**
 * Propose un nom de permission (« fonctionnalité ») pour une route.
 *
 * Classe volontairement sans dépendance Laravel : elle ne sert qu'à PROPOSER
 * des valeurs par défaut lors de la synchronisation. La correspondance
 * réellement appliquée est celle stockée en base (table route_permissions),
 * modifiable depuis Administration > Routes.
 *
 * Règles :
 *   zones.index / zones.show            -> zones.view
 *   zones.create / zones.store          -> zones.create
 *   zones.edit / zones.update           -> zones.update
 *   zones.destroy                       -> zones.delete
 *   projets.storeCadreProjet            -> projets.cadreProjet.create
 *   projets.editCadreProjet             -> projets.cadreProjet.update
 *   zones.showUploadForm + zones.upload -> zones.upload.execute
 *   projets.cadreProjet (GET)           -> projets.cadreProjet.view
 *   route sans nom : GET /export        -> export.view
 */
class RoutePermissionResolver
{
    private const CRUD = [
        'index'   => 'view',
        'show'    => 'view',
        'view'    => 'view',
        'create'  => 'create',
        'store'   => 'create',
        'edit'    => 'update',
        'update'  => 'update',
        'destroy' => 'delete',
        'delete'  => 'delete',
    ];

    /**
     * @return array{name:string,module:string,ability:string,label:string}
     */
    public function suggest(?string $routeName, string $uri, string $method = 'GET'): array
    {
        $method = strtoupper($method);
        $readOnly = in_array($method, ['GET', 'HEAD'], true);

        if ($routeName === null || $routeName === '') {
            return $this->result($this->slugFromUri($uri), $readOnly ? 'view' : 'execute');
        }

        // L'API mobile et les appels AJAX partagent les permissions des écrans web
        $routeName = preg_replace('/^(api\.v\d+|ajax)\./', '', $routeName);

        $segments = explode('.', $routeName);
        $last = array_pop($segments);
        $prefix = $segments;

        if ($prefix && isset(self::CRUD[$last])) {
            return $this->result(implode('.', $prefix), self::CRUD[$last]);
        }

        if (preg_match('/^(index|show|view|create|store|edit|update|destroy|delete)([A-Z].*)$/', $last, $m)) {
            $ability = self::CRUD[$m[1]];
            $subject = lcfirst($m[2]);

            // « showUploadForm » : le formulaire fait partie de l'action « upload »
            if (strlen($subject) > 4 && substr($subject, -4) === 'Form') {
                $subject = substr($subject, 0, -4);
                $ability = 'execute';
            }

            return $this->result(implode('.', array_merge($prefix, [$subject])), $ability);
        }

        if ($prefix && strtolower($last) === 'form') {
            return $this->result(implode('.', $prefix), 'execute');
        }

        return $this->result(implode('.', array_merge($prefix, [$last])), $readOnly ? 'view' : 'execute');
    }

    /** Clé unique d'une route : son nom, sinon « METHODE /uri ». */
    public function keyFor(?string $routeName, string $uri, string $method = 'GET'): string
    {
        if ($routeName !== null && $routeName !== '') {
            return $routeName;
        }

        return strtoupper($method) . ' /' . ltrim($uri, '/');
    }

    public function humanize(string $segment): string
    {
        $segment = str_replace(['_', '-'], ' ', $segment);
        $segment = preg_replace('/(?<=[a-z0-9])(?=[A-Z])/', ' ', $segment);

        return ucfirst(trim(mb_strtolower($segment)));
    }

    private function result(string $module, string $ability): array
    {
        $labels = function_exists('config') ? (config('access.ability_labels') ?: []) : [];
        $abilityLabel = $labels[$ability] ?? ucfirst($ability);

        $moduleLabel = implode(' › ', array_map([$this, 'humanize'], explode('.', $module)));

        return [
            'name'    => $module . '.' . $ability,
            'module'  => $module,
            'ability' => $ability,
            'label'   => $moduleLabel . ' — ' . $abilityLabel,
        ];
    }

    private function slugFromUri(string $uri): string
    {
        $parts = [];
        foreach (explode('/', trim($uri, '/')) as $part) {
            if ($part === '' || str_contains($part, '{')) {
                continue;
            }
            $clean = preg_replace('/[^A-Za-z0-9_\-]/', '', $part);
            if ($clean !== '') {
                $parts[] = $clean;
            }
        }

        return $parts ? implode('.', $parts) : 'accueil';
    }
}
