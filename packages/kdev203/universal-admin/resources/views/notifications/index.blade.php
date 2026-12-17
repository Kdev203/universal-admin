@extends('universal-admin::layouts.app')

@section('title', 'Notifications')

@section('content')
    @php
        $icons = [
            'info' => 'bi-info-circle',
            'success' => 'bi-check-circle',
            'warning' => 'bi-exclamation-triangle',
            'danger' => 'bi-x-octagon',
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Notifications</h1>
            <p class="text-body-secondary mb-0">
                {{ $unreadCount }} unread {{ \Illuminate\Support\Str::plural('notification', $unreadCount) }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('universal-admin.notifications.test') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">
                    <i class="bi bi-send me-1"></i> Send test
                </button>
            </form>

            <form method="POST" action="{{ route('universal-admin.notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary" @disabled($unreadCount === 0)>
                    <i class="bi bi-check2-all me-1"></i> Mark all as read
                </button>
            </form>

            @can('notifications.delete')
                <form method="POST" action="{{ route('universal-admin.notifications.clear') }}"
                      onsubmit="return confirm('Delete all read notifications?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="bi bi-trash me-1"></i> Clear read
                    </button>
                </form>
            @endcan
        </div>
    </div>

    <div class="card ua-card">
        <div class="card-header">
            <ul class="nav nav-pills gap-1">
                <li class="nav-item">
                    <a class="nav-link py-1 {{ $filter === 'all' ? 'active' : '' }}"
                       href="{{ route('universal-admin.notifications.index') }}">All</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link py-1 {{ $filter === 'unread' ? 'active' : '' }}"
                       href="{{ route('universal-admin.notifications.index', ['filter' => 'unread']) }}">Unread</a>
                </li>
            </ul>
        </div>

        <div class="list-group list-group-flush">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data;
                    $level = isset($icons[$data['level'] ?? '']) ? $data['level'] : 'info';
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="list-group-item d-flex gap-3 align-items-start py-3 {{ $isUnread ? 'ua-unread' : '' }}">
                    <span class="ua-notif-icon bg-{{ $level }}-subtle text-{{ $level }}">
                        <i class="bi {{ $icons[$level] }}"></i>
                    </span>

                    <div class="flex-grow-1 min-w-0">
                        <form method="POST" action="{{ route('universal-admin.notifications.read', $notification->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-link p-0 fw-semibold text-start text-decoration-none">
                                {{ $data['title'] ?? 'Notification' }}
                            </button>
                        </form>
                        <div class="text-body-secondary">{{ $data['message'] ?? '' }}</div>
                        <div class="text-body-tertiary small mt-1">
                            {{ $notification->created_at?->format('d M Y, h:i A') }}
                            &middot; {{ $notification->created_at?->diffForHumans() }}
                        </div>
                    </div>

                    @if ($isUnread)
                        <span class="badge text-bg-primary align-self-center">New</span>
                    @endif

                    @can('notifications.delete')
                        <form method="POST" action="{{ route('universal-admin.notifications.destroy', $notification->id) }}"
                              class="align-self-center">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    @endcan
                </div>
            @empty
                <div class="list-group-item text-center text-body-secondary py-5">
                    {{ $filter === 'unread' ? 'No unread notifications.' : 'No notifications yet.' }}
                </div>
            @endforelse
        </div>

        @if ($notifications->hasPages())
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-body-secondary small">
                    Showing {{ $notifications->firstItem() }}&ndash;{{ $notifications->lastItem() }} of {{ $notifications->total() }}
                </span>
                {{ $notifications->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection