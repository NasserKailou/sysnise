<?php

namespace App\Support;

use App\Models\User;

/**
 * Personne qui consulte l'API sans compte (application mobile).
 *
 * Jamais enregistré en base, aucun droit : il ne peut atteindre que les routes
 * de lecture protégées par « api.lecture », avec les données publiables.
 */
class VisiteurPublic extends User
{
    protected $table = 'users';

    public function isSuperAdmin(): bool
    {
        return false;
    }

    public function hasPermission($permission): bool
    {
        return false;
    }

    public function save(array $options = []): bool
    {
        return false;
    }
}
