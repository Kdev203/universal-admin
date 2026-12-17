<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Validation\Rule;
use Kdev203\UniversalAdmin\Models\EmailLog;
use Kdev203\UniversalAdmin\Support\ActivityLogger;

class EmailLogController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:email_logs.view', only: ['index', 'show']),
            new Middleware('can:email_logs.delete', only: ['destroy']),
        ];
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(EmailLog::STATUSES)],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        $search = trim($filters['q'] ?? '');
        $status = $filters['status'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        $logs = EmailLog::query()
            ->select(['id', 'status', 'to_address', 'subject', 'template', 'created_at'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($where) use ($search) {
                    $where->where('to_address', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($from, fn ($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to, fn ($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $statuses = EmailLog::STATUSES;

        return view('universal-admin::email-logs.index', compact('logs', 'statuses', 'search', 'status', 'from', 'to'));
    }

    public function show(EmailLog $emailLog): View
    {
        return view('universal-admin::email-logs.show', ['log' => $emailLog]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $days = (int) $request->validate([
            'days' => ['required', 'integer', 'in:30,90,180,365'],
        ])['days'];

        $count = EmailLog::where('created_at', '<', now()->subDays($days))->delete();

        ActivityLogger::log('deleted', "Cleared {$count} email log(s) older than {$days} days", null, [
            'days' => $days,
            'deleted' => $count,
        ]);

        return redirect()
            ->route('universal-admin.email-logs.index')
            ->with('success', "{$count} email log(s) older than {$days} days deleted.");
    }
}