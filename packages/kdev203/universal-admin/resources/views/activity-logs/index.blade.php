@extends('universal-admin::layouts.app')

@section('title', 'Activity Logs')

@section('content')
    @php
        $colors = [
            'created' => 'success',
            'updated' => 'info',
            'deleted' => 'danger',
            'login' => 'primary',
            'logout' => 'secondary',
            'login_failed' => 'warning',
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Activity Logs</h1>
            <p class="text-body-secondary mb-0">A record of who did what, and when.</p>
        </div>

        @can('activity_logs.delete')
            <form method="POST" action="{{ route('universal-admin.activity-logs.destroy') }}"
                  class="d-flex gap-2" onsubmit="return confirm('Permanently delete the selected old logs?')">
                @csrf
                @method('DELETE')
                <select name="days" class="form-select form-select-sm w-auto" aria-label="Delete logs older than">
                    <option value="30">Older than 30 days</option>
                    <option value="90">Older than 90 days</option>
                    <option value="180">Older than 180 days</option>
                    <option value="365">Older than 1 year</option>
                </select>
                <button type="submit" class="btn btn-sm btn-outline-danger text-nowrap">
                    <i class="bi bi-trash"></i> Clear
                </button>
            </form>
        @endcan
    </div>

    <div class="card ua-card">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('universal-admin.activity-logs.index') }}" class="row g-2">
                <div class="col-12 col-md-4">
                    <input type="search" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Search description, user or IP...">
                </div>
                <div class="col-6 col-md-2">
                    <select name="event" class="form-select">
                        <option value="">All events</option>
                        @foreach ($events as $eventName)
                            <option value="{{ $eventName }}" @selected($event === $eventName)>
                                {{ str_replace('_', ' ', ucfirst($eventName)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="from" value="{{ $from }}" class="form-control" aria-label="From date">
                </div>
                <div class="col-6 col-md-2">
                    <input type="date" name="to" value="{{ $to }}" class="form-control" aria-label="To date">
                </div>
                <div class="col-6 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('universal-admin.activity-logs.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>User</th>
                        <th>Event</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php
                            $who = $log->causer_name ?: 'System';
                            $color = $colors[$log->event] ?? 'secondary';
                        @endphp
                        <tr>
                            <td class="text-nowrap">
                                <div>{{ $log->created_at?->format('d M Y, h:i A') }}</div>
                                <div class="text-body-secondary small">{{ $log->created_at?->diffForHumans() }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="ua-avatar">{{ strtoupper(substr($who, 0, 1)) }}</span>
                                    <span class="{{ $log->causer_name ? '' : 'text-body-secondary' }}">{{ $who }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">
                                    {{ str_replace('_', ' ', ucfirst($log->event)) }}
                                </span>
                            </td>
                            <td>
                                {{ $log->description }}

                                @if ($log->properties)
                                    <div>
                                        <a class="small text-decoration-none" data-bs-toggle="collapse"
                                           href="#log-{{ $log->id }}" role="button" aria-expanded="false">
                                            <i class="bi bi-chevron-down"></i> Details
                                        </a>
                                    </div>
                                    <div class="collapse mt-2" id="log-{{ $log->id }}">
                                        <pre class="ua-log-props">{{ json_encode($log->properties, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                                    </div>
                                @endif
                            </td>
                            <td class="text-body-secondary text-nowrap" title="{{ $log->user_agent }}">
                                {{ $log->ip_address ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">No activity found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-body-secondary small">
                    Showing {{ $logs->firstItem() }}&ndash;{{ $logs->lastItem() }} of {{ $logs->total() }}
                </span>
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection