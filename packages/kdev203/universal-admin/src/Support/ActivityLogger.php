<?php

namespace Kdev203\UniversalAdmin\Support;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Kdev203\UniversalAdmin\Models\ActivityLog;

class ActivityLogger
{
    /**
     * Ek activity record karo. Kabhi exception nahi fenkta, logging se request nahi tootni chahiye.
     */
    public static function log(
        string $event,
        string $description,
        ?Model $subject = null,
        array $properties = [],
        ?Authenticatable $causer = null
    ): void {
        try {
            $causer ??= auth(config('universal-admin.guard'))->user();
            $console = app()->runningInConsole();

            ActivityLog::create([
                'user_id' => $causer ? (string) $causer->getAuthIdentifier() : null,
                'causer_name' => $causer->name ?? null,
                'event' => $event,
                'description' => Str::limit($description, 500, ''),
                'subject_type' => $subject?->getMorphClass(),
                'subject_id' => $subject ? (string) $subject->getKey() : null,
                'properties' => $properties ?: null,
                'ip_address' => $console ? null : request()->ip(),
                'user_agent' => $console ? null : Str::limit((string) request()->userAgent(), 255, ''),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** User ke roles badle to diff log karo (kuch nahi badla to kuch nahi) */
    public static function roleChange(Model $user, array $before, array $after): void
    {
        $added = array_values(array_diff($after, $before));
        $removed = array_values(array_diff($before, $after));

        if ($added === [] && $removed === []) {
            return;
        }

        self::log('updated', "Roles changed for {$user->name}", $user, array_filter([
            'roles_added' => $added,
            'roles_removed' => $removed,
        ]));
    }
}