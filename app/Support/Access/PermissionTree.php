<?php

namespace App\Support\Access;

/**
 * Transforme une liste de permissions en arbre prêt à afficher :
 *
 *   groupe (1er segment du module)
 *     └─ module (ex. « projets.planFinancements »)
 *          ├─ standard : view / create / update / delete
 *          └─ others   : autres permissions du module
 */
class PermissionTree
{
    public const STANDARD = ['view', 'create', 'update', 'delete'];

    /**
     * @param  iterable<\App\Models\Permission>  $permissions
     * @return array<string,array{label:string,count:int,modules:array<string,array>}>
     */
    public static function build(iterable $permissions): array
    {
        $resolver = new RoutePermissionResolver();
        $moduleLabels = config('access.module_labels', []);
        $tree = [];

        foreach ($permissions as $permission) {
            $module = $permission->module ?: 'general';
            $group = explode('.', $module)[0];

            if (! isset($tree[$group])) {
                $tree[$group] = [
                    'label'   => $moduleLabels[$group] ?? $resolver->humanize($group),
                    'count'   => 0,
                    'modules' => [],
                ];
            }

            if (! isset($tree[$group]['modules'][$module])) {
                $tree[$group]['modules'][$module] = [
                    'label'    => implode(' › ', array_map([$resolver, 'humanize'], explode('.', $module))),
                    'standard' => array_fill_keys(self::STANDARD, null),
                    'others'   => [],
                ];
            }

            $tree[$group]['count']++;

            $ability = substr(strrchr('.' . $permission->name, '.'), 1);
            $isStandard = in_array($ability, self::STANDARD, true)
                && $permission->name === $module . '.' . $ability;

            if ($isStandard) {
                $tree[$group]['modules'][$module]['standard'][$ability] = $permission;
            } else {
                $tree[$group]['modules'][$module]['others'][] = $permission;
            }
        }

        ksort($tree);
        foreach ($tree as &$group) {
            ksort($group['modules']);
        }

        return $tree;
    }

    /** Libellé court d'une permission « autre » : la partie après « — ». */
    public static function shortLabel($permission): string
    {
        $label = $permission->label ?: $permission->name;
        $pos = mb_strrpos($label, ' — ');

        return $pos === false ? $label : mb_substr($label, $pos + 3);
    }
}
