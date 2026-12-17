<?php

namespace Kdev203\UniversalAdmin\Models;

use Illuminate\Database\Eloquent\Model;
use Kdev203\UniversalAdmin\Support\TemplateRenderer;

class EmailTemplate extends Model
{
    protected $table = 'universal_admin_email_templates';

    protected $fillable = ['slug', 'name', 'subject', 'body', 'variables', 'is_active'];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** Built-in + is template ki apni declared variables */
    public function availableVariables(): array
    {
        return array_values(array_unique(array_merge(
            array_keys(TemplateRenderer::globals()),
            $this->variables ?? []
        )));
    }

    /** Preview / test ke liye: har variable ki jagah [variable] */
    public function sampleData(): array
    {
        $data = [];

        foreach ($this->variables ?? [] as $variable) {
            $data[$variable] = "[{$variable}]";
        }

        return $data;
    }

    /** @return array{subject: string, body: string} */
    public function render(array $data = []): array
    {
        // Declared variable ki value na mile to khali string
        $declared = array_fill_keys($this->variables ?? [], '');
        $data = array_merge(TemplateRenderer::globals(), $declared, $data);

        return [
            'subject' => TemplateRenderer::plain($this->subject, $data),
            'body' => TemplateRenderer::html($this->body, $data),
        ];
    }
}