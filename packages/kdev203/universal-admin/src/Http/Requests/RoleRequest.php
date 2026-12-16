<?php

namespace Kdev203\UniversalAdmin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Kdev203\UniversalAdmin\Support\PermissionRegistry;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permission check route/controller middleware me hota hai
    }

    public function rules(): array
    {
        $roleId = $this->route('role')?->getKey();

        return [
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::unique(config('permission.table_names.roles', 'roles'), 'name')
                    ->where('guard_name', config('universal-admin.guard'))
                    ->ignore($roleId),
            ],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(PermissionRegistry::names())],
        ];
    }
}