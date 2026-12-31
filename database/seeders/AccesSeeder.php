<?php

namespace Database\Seeders;

/** Rôles, permissions et droits des pages. */
class AccesSeeder extends JsonSeeder
{
    protected array $tables = [
        'roles',
        'permissions',
        'permission_role',
        'route_permissions',
    ];
}
