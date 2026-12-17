<?php

namespace Kdev203\UniversalAdmin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Permission check controller middleware me hota hai
    }

    /** "name, order_id" ko ['name', 'order_id'] bana do */
    protected function prepareForValidation(): void
    {
        $variables = collect(explode(',', (string) $this->input('variables')))
            ->map(fn ($variable) => trim($variable))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->merge(['variables' => $variables]);
    }

    public function rules(): array
    {
        $template = $this->route('email_template');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                $template ? 'nullable' : 'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('universal_admin_email_templates', 'slug')->ignore($template?->getKey()),
            ],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:100000'],
            'variables' => ['array', 'max:30'],
            'variables.*' => ['string', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'slug.regex' => 'The slug may only contain lowercase letters, numbers, hyphens and underscores.',
            'variables.*.regex' => 'Variable names may only contain letters, numbers and underscores.',
        ];
    }
}