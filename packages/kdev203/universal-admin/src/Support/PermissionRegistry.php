<?php

namespace Kdev203\UniversalAdmin\Support;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionRegistry
{
    public static function modules(): array
    {
        return config('universal-admin.modules', []);
    }

    /** Saari permission names: ['users.view', 'users.create', ...] */
    public static function names(): array
    {
        $names = [];

        foreach (self::modules() as $key => $module) {
            foreach ($module['actions'] as $action) {
                $names[] = "{$key}.{$action}";
            }
        }

        return $names;
    }

    /** Matrix ke columns: view, create, edit, delete, phir baaki (export, download...) */
    public static function columns(): array
    {
        $order = ['view', 'create', 'edit', 'delete'];

        return collect(self::modules())
            ->flatMap(fn ($module) => $module['actions'])
            ->unique()
            ->sortBy(fn ($action) => ($i = array_search($action, $order, true)) === false ? 100 : $i)
            ->values()
            ->all();
    }

    /** Config ke hisaab se DB me missing permissions aur Super Admin role bana do. */
    public static function sync(): void
    {
        $guard = config('universal-admin.guard');

        $existing = Permission::where('guard_name', $guard)->pluck('name')->all();

        foreach (array_diff(self::names(), $existing) as $name) {
            Permission::create(['name' => $name, 'guard_name' => $guard]);
        }

        Role::findOrCreate(config('universal-admin.super_admin_role'), $guard);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}