<?php

namespace Kdev203\UniversalAdmin\Support;

use Illuminate\Support\Facades\Notification;
use Kdev203\UniversalAdmin\Notifications\AdminNotification;

class Notifier
{
    private const LEVELS = ['info', 'success', 'warning', 'danger'];

    /**
     * Kisi bhi user(s) ko notification bhejo. Kabhi exception nahi fenkta.
     *
     * @param mixed $users  Ek user, ya users ki collection/array
     */
    public static function send(
        mixed $users,
        string $title,
        string $message,
        ?string $url = null,
        string $level = 'info'
    ): void {
        try {
            if (! in_array($level, self::LEVELS, true)) {
                $level = 'info';
            }

            Notification::send($users, new AdminNotification($title, $message, $url, $level));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Admin panel access wale saare active users (aur Super Admins) ko bhejo */
    public static function toAdmins(
        string $title,
        string $message,
        ?string $url = null,
        string $level = 'info',
        bool $exceptCurrent = true
    ): void {
        try {
            PermissionRegistry::sync();

            $model = config('auth.providers.users.model');
            $superRole = config('universal-admin.super_admin_role');
            $currentId = $exceptCurrent ? auth(config('universal-admin.guard'))->id() : null;

            $admins = $model::query()
                ->where('is_active', true)
                ->where(function ($query) use ($superRole) {
                    $query->permission('admin.access')
                        ->orWhereHas('roles', fn ($roles) => $roles->where('name', $superRole));
                })
                ->when($currentId, fn ($query) => $query->whereKeyNot($currentId))
                ->get();

            if ($admins->isNotEmpty()) {
                self::send($admins, $title, $message, $url, $level);
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }
}