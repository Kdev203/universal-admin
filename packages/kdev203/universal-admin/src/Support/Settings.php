<?php

namespace Kdev203\UniversalAdmin\Support;

use Illuminate\Support\Facades\Cache;
use Kdev203\UniversalAdmin\Models\Setting;

class Settings
{
    private const CACHE_KEY = 'universal-admin.settings';

    /** Jab DB me kuch save na ho tab ye defaults chalenge */
    public static function defaults(): array
    {
        return [
            'app_name' => config('universal-admin.name'),
            'timezone' => config('app.timezone'),
            'mail_enabled' => true,
            'mail_from_name' => config('mail.from.name'),
            'mail_from_address' => config('mail.from.address'),
        ];
    }

    /** DB me saved saari settings (cache se) */
    public static function stored(): array
    {
        try {
            return Cache::rememberForever(
                self::CACHE_KEY,
                fn () => Setting::query()->pluck('value', 'key')->all()
            );
        } catch (\Throwable) {
            // Table abhi bani nahi (migrate se pehle) ya DB/cache down: defaults pe chalo
            return [];
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $value = self::stored()[$key] ?? null;

        if ($value === null || $value === '') {
            return $default ?? (self::defaults()[$key] ?? null);
        }

        return $value;
    }

    public static function bool(string $key): bool
    {
        return filter_var(self::get($key), FILTER_VALIDATE_BOOLEAN);
    }

    /** Form ke liye: saari keys, saved ya default value ke saath */
    public static function all(): array
    {
        $values = [];

        foreach (array_keys(self::defaults()) as $key) {
            $values[$key] = self::get($key);
        }

        return $values;
    }

    public static function set(array $values): void
    {
        foreach ($values as $key => $value) {
            if (is_bool($value)) {
                $value = $value ? '1' : '0';
            }

            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget(self::CACHE_KEY);
    }

    /** Saved settings ko running app pe lagao (timezone, naam, mail from) */
    public static function apply(): void
    {
        $timezone = self::get('timezone');

        if ($timezone && in_array($timezone, timezone_identifiers_list(), true)) {
            config(['app.timezone' => $timezone]);
            date_default_timezone_set($timezone);
        }

        if ($name = self::get('app_name')) {
            config(['universal-admin.name' => $name]);
        }

        if ($fromName = self::get('mail_from_name')) {
            config(['mail.from.name' => $fromName]);
        }

        if ($fromAddress = self::get('mail_from_address')) {
            config(['mail.from.address' => $fromAddress]);
        }
    }
}