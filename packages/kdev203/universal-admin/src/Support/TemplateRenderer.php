<?php

namespace Kdev203\UniversalAdmin\Support;

class TemplateRenderer
{
    private const PATTERN = '/\{\{\s*([a-zA-Z0-9_]+)\s*\}\}/';

    /** Har template me hamesha milne wali variables */
    public static function globals(): array
    {
        return [
            'app_name' => config('universal-admin.name'),
            'app_url' => config('app.url'),
            'current_year' => date('Y'),
        ];
    }

    /** HTML body ke liye: values escape hoti hain */
    public static function html(string $text, array $data): string
    {
        return preg_replace_callback(self::PATTERN, function (array $match) use ($data) {
            return array_key_exists($match[1], $data)
                ? e(self::stringify($data[$match[1]]))
                : $match[0];
        }, $text);
    }

    /** Subject ke liye: plain text, newlines hata do (header injection se bachav) */
    public static function plain(string $text, array $data): string
    {
        $result = preg_replace_callback(self::PATTERN, function (array $match) use ($data) {
            return array_key_exists($match[1], $data)
                ? self::stringify($data[$match[1]])
                : $match[0];
        }, $text);

        return trim(preg_replace('/\s*[\r\n]+\s*/', ' ', $result));
    }

    private static function stringify(mixed $value): string
    {
        return is_scalar($value) || $value instanceof \Stringable ? (string) $value : '';
    }
}