<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Kdev203\UniversalAdmin\Models\ActivityLog;
use Kdev203\UniversalAdmin\Support\ActivityLogger;

class ActivityLogController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:activity_logs.view', only: ['index']),
            new Middleware('can:activity_logs.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'event' => ['nullable', 'string', 'max:50'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $search = trim($filters['q'] ?? '');
        $event = $filters['event'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        $logs = ActivityLog::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('description', 'like', "%{$search}%")
                        ->orWhere('causer_name', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%");
                });
            })
            ->when($event, fn ($query) => $query->where('event', $event))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $events = ActivityLog::query()->distinct()->orderBy('event')->pluck('event');

        return view('universal-admin::activity-logs.index', compact('logs', 'events', 'search', 'event', 'from', 'to'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $days = (int) $request->validate([
            'days' => ['required', 'integer', 'in:30,90,180,365'],
        ])['days'];

        $count = ActivityLog::where('created_at', '<', now()->subDays($days))->delete();

        // Clear karna bhi ek activity hai, aur ye naya record bacha rahega
        ActivityLogger::log('deleted', "Cleared {$count} activity log(s) older than {$days} days", null, [
            'days' => $days,
            'deleted' => $count,
        ]);

        return redirect()
            ->route('universal-admin.activity-logs.index')
            ->with('success', "{$count} log(s) older than {$days} days deleted.");
    }
}