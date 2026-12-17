@extends('universal-admin::layouts.app')

@section('title', 'Email Logs')

@section('content')
    @php
        $colors = ['sent' => 'success', 'failed' => 'danger', 'blocked' => 'warning', 'pending' => 'secondary'];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Email Logs</h1>
            <p class="text-body-secondary mb-0">Every email the application tried to send.</p>
        </div>

        @can('email_logs.delete')
            <form method="POST" action="{{ route('universal-admin.email-logs.destroy') }}"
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
            <form method="GET" action="{{ route('universal-admin.email-logs.index') }}" class="row g-2">
                <div class="col-12 col-md-4">
                    <input type="search" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Search recipient or subject...">
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach ($statuses as $statusName)
                            <option value="{{ $statusName }}" @selected($status === $statusName)>{{ ucfirst($statusName) }}</option>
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
                    <a href="{{ route('universal-admin.email-logs.index') }}" class="btn btn-outline-secondary" title="Reset">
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
                        <th>To</th>
                        <th>Subject</th>
                        <th>Template</th>
                        <th>Status</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                        @php($color = $colors[$log->status] ?? 'secondary')
                        <tr>
                            <td class="text-nowrap">
                                <div>{{ $log->created_at?->format('d M Y, h:i A') }}</div>
                                <div class="text-body-secondary small">{{ $log->created_at?->diffForHumans() }}</div>
                            </td>
                            <td>{{ \Illuminate\Support\Str::limit($log->to_address, 40) }}</td>
                            <td class="text-body-secondary">{{ \Illuminate\Support\Str::limit($log->subject, 50) }}</td>
                            <td>
                                @if ($log->template)
                                    <code class="small">{{ $log->template }}</code>
                                @else
                                    <span class="text-body-tertiary">&mdash;</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $color }}-subtle text-{{ $color }}">{{ ucfirst($log->status) }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('universal-admin.email-logs.show', $log) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-body-secondary py-5">No emails logged yet.</td>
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