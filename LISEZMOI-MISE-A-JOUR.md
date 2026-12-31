# Mettre à jour une installation SysNISE

Prérequis : PHP 8.4.1 ou plus récent (exigé par le `composer.lock` du projet) et PostgreSQL 14+.
Faites l'essai sur une **copie** avant la production.

## 1. Sauvegarder

```bash
pg_dump -U postgres -Fc sysnise > sysnise_avant_mise_a_jour.dump
cp -r sysnise sysnise_avant_mise_a_jour
```

## 2. Appliquer le code (au choix)

**Avec le patch**, à la racine de l'ancien projet (dépôt Git, commit 5b50e60) :

```bash
git checkout -b nettoyage
git apply --check --whitespace=nowarn sysnise-nettoyage.patch
git apply --whitespace=nowarn sysnise-nettoyage.patch
```

Si `--check` signale un conflit, votre code a changé depuis : `git apply --3way sysnise-nettoyage.patch`.

**Avec le code complet** : décompressez `sysnise-source.zip` dans un dossier neuf, puis recopiez votre
`.env`, `storage/app` et les fichiers téléversés.

## 3. Mettre à jour la base

```bash
psql -U postgres -d sysnise -v ON_ERROR_STOP=1 -f database/sql/mise_a_jour.sql
```

Le script peut être relancé sans risque et n'efface aucune ligne.

## 4. Relancer l'application

```bash
composer install
composer dump-autoload
php artisan optimize:clear
php artisan access:sync
```

## 5. Attribuer les nouveaux droits

Connectez-vous en administrateur, puis **Administration > Matrice** : cochez les nouvelles
fonctionnalités pour chaque rôle. Une route sans droit attribué est refusée à tous les non-administrateurs.

## Revenir en arrière

Restaurez le dossier sauvegardé et la base (`pg_restore --clean --if-exists -d sysnise sysnise_avant_mise_a_jour.dump`).
