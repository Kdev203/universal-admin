<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Kdev203\UniversalAdmin\Support\Notifier;

class NotificationController implements HasMiddleware
{
    /**
     * Bell (feed, read, read-all) har panel user ke apne notifications pe chalti hai, isliye
     * uspe extra permission nahi. Page dekhne aur delete karne ke liye permission chahiye.
     */
    public static function middleware(): array
    {
        return [
            new Middleware('can:notifications.view', only: ['index', 'test']),
            new Middleware('can:notifications.delete', only: ['destroy', 'clear']),
        ];
    }

    public function index(Request $request): View
    {
        $filter = $request->query('filter') === 'unread' ? 'unread' : 'all';
        $user = $this->user();

        $notifications = $user->notifications()
            ->when($filter === 'unread', fn ($query) => $query->whereNull('read_at'))
            ->paginate(15)
            ->withQueryString();

        $unreadCount = $user->unreadNotifications()->count();

        return view('universal-admin::notifications.index', compact('notifications', 'filter', 'unreadCount'));
    }

    /** Bell dropdown ke liye JSON */
    public function feed(): JsonResponse
    {
        $user = $this->user();

        $items = $user->notifications()->limit(8)->get()->map(function ($notification) {
            $data = $notification->data;

            return [
                'id' => $notification->id,
                'title' => $data['title'] ?? 'Notification',
                'message' => $data['message'] ?? '',
                'level' => $data['level'] ?? 'info',
                'read' => $notification->read_at !== null,
                'time' => $notification->created_at?->diffForHumans(),
                'read_url' => route('universal-admin.notifications.read', $notification->id, false),
            ];
        });

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'items' => $items,
        ]);
    }

    public function read(Request $request, string $notification): JsonResponse|RedirectResponse
    {
        $item = $this->user()->notifications()->findOrFail($notification);
        $item->markAsRead();

        $url = $this->safeUrl($item->data['url'] ?? null);

        if ($request->expectsJson()) {
            return response()->json(['url' => $url]);
        }

        return redirect($url ?? route('universal-admin.notifications.index'));
    }

    public function readAll(Request $request): JsonResponse|RedirectResponse
    {
        $this->user()->unreadNotifications()->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(string $notification): RedirectResponse
    {
        $this->user()->notifications()->findOrFail($notification)->delete();

        return back()->with('success', 'Notification deleted.');
    }

    public function clear(): RedirectResponse
    {
        $this->user()->notifications()->whereNotNull('read_at')->delete();

        return back()->with('success', 'Read notifications cleared.');
    }

    public function test(): RedirectResponse
    {
        Notifier::send(
            $this->user(),
            'Test notification',
            'Notifications are working. This one was sent to you from the Notifications page.',
            route('universal-admin.notifications.index', [], false),
            'success'
        );

        return back()->with('success', 'Test notification sent.');
    }

    private function user()
    {
        return auth(config('universal-admin.guard'))->user();
    }

    /** Sirf apni site ke links pe redirect (open redirect se bachav) */
    private function safeUrl(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        if (str_starts_with($url, '/') && ! str_starts_with($url, '//')) {
            return $url;
        }

        $base = url('/');

        return $url === $base || str_starts_with($url, $base . '/') ? $url : null;
    }
}