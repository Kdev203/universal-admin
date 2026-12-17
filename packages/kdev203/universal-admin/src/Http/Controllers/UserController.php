<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Hash;
use Kdev203\UniversalAdmin\Http\Requests\UserRequest;
use Spatie\Permission\Models\Role;
use Kdev203\UniversalAdmin\Support\ActivityLogger;
class UserController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:users.view', only: ['index']),
            new Middleware('can:users.create', only: ['create', 'store']),
            new Middleware('can:users.edit', only: ['edit', 'update', 'toggleStatus']),
            new Middleware('can:users.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $model = $this->model();
        $search = trim((string) $request->query('q'));
        $role = $request->query('role');
        $status = $request->query('status');

        $users = $model::query()
            ->with('roles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($role, fn ($query) => $query->whereHas('roles', fn ($q) => $q->where('name', $role)))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::where('guard_name', $this->guardName())->orderBy('name')->pluck('name');

        return view('universal-admin::users.index', compact('users', 'roles', 'search', 'role', 'status'));
    }

    public function create(): View
    {
        $model = $this->model();

        return view('universal-admin::users.form', [
            'user' => new $model,
            'roles' => $this->assignableRoles(),
            'selected' => [],
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $model = $this->model();

        $user = new $model;
        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            
            'is_active' => $request->boolean('is_active'),
        ])->save();

        $user->syncRoles($data['roles'] ?? []);
        ActivityLogger::roleChange($user, [], $data['roles'] ?? []);

        return redirect()
            ->route('universal-admin.users.index')
            ->with('success', "User \"{$user->name}\" created.");
    }

    public function edit(string|int $user): View
    {
        $user = $this->findUser($user);
        $this->authorizeTarget($user);

        return view('universal-admin::users.form', [
            'user' => $user,
            'roles' => $this->assignableRoles(),
            'selected' => $user->roles->pluck('name')->all(),
        ]);
    }

    public function update(UserRequest $request, string|int $user): RedirectResponse
    {
        $user = $this->findUser($user);
        $this->authorizeTarget($user);

        $data = $request->validated();
        $roles = $data['roles'] ?? [];
        $isActive = $request->boolean('is_active');

        if ($this->isLastSuperAdmin($user)
            && (! in_array(config('universal-admin.super_admin_role'), $roles, true) || ! $isActive)) {
            return back()->withInput()->with('error', 'You cannot remove or deactivate the last Super Admin.');
        }

        if ($this->isSelf($user) && ! $isActive) {
            return back()->withInput()->with('error', 'You cannot deactivate your own account.');
        }

        $user->forceFill([
            'name' => $data['name'],
            'email' => $data['email'],
            'is_active' => $isActive,
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        $rolesBefore = $user->roles->pluck('name')->all();
        $user->syncRoles($roles);
        ActivityLogger::roleChange($user, $rolesBefore, $roles);

        return redirect()
            ->route('universal-admin.users.index')
            ->with('success', "User \"{$user->name}\" updated.");
    }

    public function toggleStatus(string|int $user): RedirectResponse
    {
        $user = $this->findUser($user);
        $this->authorizeTarget($user);

        $activating = ! (bool) $user->is_active;

        if (! $activating && $this->isSelf($user)) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        if (! $activating && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'You cannot deactivate the last Super Admin.');
        }

        $user->forceFill(['is_active' => $activating])->save();

        return back()->with('success', 'User ' . ($activating ? 'activated' : 'deactivated') . '.');
    }

    public function destroy(string|int $user): RedirectResponse
    {
        $user = $this->findUser($user);
        $this->authorizeTarget($user);

        if ($this->isSelf($user)) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($this->isLastSuperAdmin($user)) {
            return back()->with('error', 'You cannot delete the last Super Admin.');
        }

        $user->delete();

        return redirect()
            ->route('universal-admin.users.index')
            ->with('success', 'User deleted.');
    }

    /* ---------------------------------------------------------------- */

    private function model(): string
    {
        return config('auth.providers.users.model');
    }

    private function guardName(): string
    {
        return config('universal-admin.guard');
    }

    private function actor()
    {
        return auth($this->guardName())->user();
    }

    private function findUser(string|int $id)
    {
        $model = $this->model();

        return $model::findOrFail($id);
    }

    private function isSuperAdmin($user): bool
    {
        return $user->hasRole(config('universal-admin.super_admin_role'));
    }

    private function isSelf($user): bool
    {
        return $this->actor()->getKey() === $user->getKey();
    }

    /** Super Admin ko sirf Super Admin hi manage kar sakta hai */
    private function authorizeTarget($user): void
    {
        abort_if(
            $this->isSuperAdmin($user) && ! $this->isSuperAdmin($this->actor()),
            403,
            'Only a Super Admin can manage a Super Admin.'
        );
    }

    /** Ye user Super Admin hai aur koi doosra active Super Admin nahi bacha */
    private function isLastSuperAdmin($user): bool
    {
        if (! $this->isSuperAdmin($user)) {
            return false;
        }

        $model = $this->model();

        return $model::role(config('universal-admin.super_admin_role'))
            ->where('is_active', true)
            ->whereKeyNot($user->getKey())
            ->doesntExist();
    }

    private function assignableRoles()
    {
        $roles = Role::where('guard_name', $this->guardName())->orderBy('name')->pluck('name');

        if (! $this->isSuperAdmin($this->actor())) {
            $roles = $roles->reject(fn ($name) => $name === config('universal-admin.super_admin_role'))->values();
        }

        return $roles;
    }
}