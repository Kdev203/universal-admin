<?php

namespace Kdev203\UniversalAdmin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permission check controller middleware me hota hai
    }

    public function rules(): array
    {
        return [
            'app_name' => ['required', 'string', 'max:60'],
            'timezone' => ['required', 'string', Rule::in(timezone_identifiers_list())],
            'mail_enabled' => ['nullable', 'boolean'],
            'mail_from_name' => ['nullable', 'string', 'max:100'],
            'mail_from_address' => ['nullable', 'email', 'max:255'],
        ];
    }
}