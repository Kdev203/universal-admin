<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Kdev203\UniversalAdmin\Http\Requests\RoleRequest;
use Kdev203\UniversalAdmin\Support\ActivityLogger;
use Kdev203\UniversalAdmin\Support\PermissionRegistry;
use Spatie\Permission\Models\Role;

class RoleController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:roles.view', only: ['index']),
            new Middleware('can:roles.create', only: ['create', 'store']),
            new Middleware('can:roles.edit', only: ['edit', 'update']),
            new Middleware('can:roles.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        PermissionRegistry::sync();

        $roles = Role::query()
            ->where('guard_name', $this->guard())
            ->withCount(['permissions', 'users'])
            ->orderBy('name')
            ->get();

        return view('universal-admin::roles.index', compact('roles'));
    }

    public function create(): View
    {
        return view('universal-admin::roles.form', $this->formData(new Role()));
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        PermissionRegistry::sync();

        $role = Role::create([
            'name' => $request->validated('name'),
            'guard_name' => $this->guard(),
        ]);

        $permissions = $request->validated('permissions', []);
        $role->syncPermissions($permissions);

        ActivityLogger::log('created', "Role {$role->name} created", $role, [
            'permissions' => array_values($permissions),
        ]);

        return redirect()
            ->route('universal-admin.roles.index')
            ->with('success', "Role \"{$role->name}\" created.");
    }

    public function edit(Role $role): View|RedirectResponse
    {
        if ($this->isProtected($role)) {
            return $this->protectedResponse();
        }

        return view('universal-admin::roles.form', $this->formData($role));
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        if ($this->isProtected($role)) {
            return $this->protectedResponse();
        }

        PermissionRegistry::sync();

        $oldName = $role->name;
        $oldPermissions = $this->permissionNames($role);

        $role->update(['name' => $request->validated('name')]);
        $role->syncPermissions($request->validated('permissions', []));
        $role->load('permissions');

        $newPermissions = $this->permissionNames($role);

        $changes = array_filter([
            'name' => $oldName !== $role->name ? ['old' => $oldName, 'new' => $role->name] : null,
            'permissions_added' => array_values(array_diff($newPermissions, $oldPermissions)),
            'permissions_removed' => array_values(array_diff($oldPermissions, $newPermissions)),
        ]);

        if ($changes !== []) {
            ActivityLogger::log('updated', "Role {$role->name} updated", $role, $changes);
        }

        return redirect()
            ->route('universal-admin.roles.index')
            ->with('success', "Role \"{$role->name}\" updated.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($this->isProtected($role)) {
            return $this->protectedResponse();
        }

        if ($role->users()->count() > 0) {
            return redirect()
                ->route('universal-admin.roles.index')
                ->with('error', 'This role is assigned to users. Remove it from them first.');
        }

        $name = $role->name;
        $role->delete();

        ActivityLogger::log('deleted', "Role {$name} deleted");

        return redirect()
            ->route('universal-admin.roles.index')
            ->with('success', 'Role deleted.');
    }

    private function formData(Role $role): array
    {
        return [
            'role' => $role,
            'modules' => PermissionRegistry::modules(),
            'columns' => PermissionRegistry::columns(),
            'selected' => $role->exists ? $role->permissions->pluck('name')->all() : [],
        ];
    }

    private function permissionNames(Role $role): array
    {
        return $role->permissions->pluck('name')->sort()->values()->all();
    }

    private function isProtected(Role $role): bool
    {
        return $role->name === config('universal-admin.super_admin_role');
    }

    private function protectedResponse(): RedirectResponse
    {
        return redirect()
            ->route('universal-admin.roles.index')
            ->with('error', 'The Super Admin role cannot be modified or deleted.');
    }

    private function guard(): string
    {
        return config('universal-admin.guard');
    }
}