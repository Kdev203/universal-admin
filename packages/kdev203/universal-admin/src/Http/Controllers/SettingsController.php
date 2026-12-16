<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Str;
use Kdev203\UniversalAdmin\Http\Requests\SettingsRequest;
use Kdev203\UniversalAdmin\Support\Settings;

class SettingsController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:settings.view', only: ['edit']),
            new Middleware('can:settings.edit', only: ['update']),
        ];
    }

    public function edit(): View
    {
        return view('universal-admin::settings.edit', [
            'settings' => Settings::all(),
            'timezones' => $this->timezoneOptions(),
        ]);
    }

    public function update(SettingsRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Settings::set([
            'app_name' => $data['app_name'],
            'timezone' => $data['timezone'],
            'mail_enabled' => $request->boolean('mail_enabled'),
            'mail_from_name' => $data['mail_from_name'] ?? null,
            'mail_from_address' => $data['mail_from_address'] ?? null,
        ]);

        return redirect()
            ->route('universal-admin.settings.edit')
            ->with('success', 'Settings saved.');
    }

    /** ['Asia' => ['Asia/Kolkata' => '(UTC+05:30) Asia/Kolkata', ...], ...] */
    private function timezoneOptions(): array
    {
        $options = [];

        foreach (timezone_identifiers_list() as $timezone) {
            $region = str_contains($timezone, '/') ? Str::before($timezone, '/') : 'Other';
            $offset = now($timezone)->format('P');

            $options[$region][$timezone] = "(UTC{$offset}) " . str_replace('_', ' ', $timezone);
        }

        return $options;
    }
}