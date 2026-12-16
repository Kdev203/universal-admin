<?php

namespace Kdev203\UniversalAdmin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permission check controller middleware me hota hai
    }

    public function rules(): array
    {
        $model = config('auth.providers.users.model');
        $table = (new $model)->getTable();
        $userId = $this->route('user');

        $superRole = config('universal-admin.super_admin_role');
        $actor = $this->user(config('universal-admin.guard'));

        $allowedRoles = Role::where('guard_name', config('universal-admin.guard'))->pluck('name');

        // Super Admin role sirf Super Admin hi assign kar sakta hai
        if (! $actor->hasRole($superRole)) {
            $allowedRoles = $allowedRoles->reject(fn ($name) => $name === $superRole);
        }

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique($table, 'email')->ignore($userId)],
            'password' => [$userId ? 'nullable' : 'required', 'confirmed', Password::min(8)],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', Rule::in($allowedRoles->values()->all())],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}