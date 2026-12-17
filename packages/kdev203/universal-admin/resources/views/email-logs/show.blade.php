@extends('universal-admin::layouts.app')

@section('title', 'Email Log')

@section('content')
    @php
        $colors = ['sent' => 'success', 'failed' => 'danger', 'blocked' => 'warning', 'pending' => 'secondary'];
        $color = $colors[$log->status] ?? 'secondary';
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">
                Email Log
                <span class="badge bg-{{ $color }}-subtle text-{{ $color }} fs-6 ms-1">{{ ucfirst($log->status) }}</span>
            </h1>
            <p class="text-body-secondary mb-0">{{ $log->created_at?->format('d M Y, h:i:s A') }}</p>
        </div>
        <a href="{{ route('universal-admin.email-logs.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if ($log->error)
        <div class="alert alert-{{ $log->status === 'blocked' ? 'warning' : 'danger' }}">
            <i class="bi bi-exclamation-triangle me-1"></i> {{ $log->error }}
        </div>
    @endif

    <div class="card ua-card">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-2">To</dt>
                <dd class="col-sm-10">{{ $log->to_address ?: '—' }}</dd>

                <dt class="col-sm-2">From</dt>
                <dd class="col-sm-10">{{ $log->from_address ?: '—' }}</dd>

                <dt class="col-sm-2">Subject</dt>
                <dd class="col-sm-10">{{ $log->subject ?: '—' }}</dd>

                <dt class="col-sm-2">Template</dt>
                <dd class="col-sm-10">
                    @if ($log->template)
                        <code>{{ $log->template }}</code>
                    @else
                        &mdash;
                    @endif
                </dd>
            </dl>
        </div>

        @if ($log->body)
            <div class="card-body border-top">
                <iframe class="ua-mail-frame" sandbox srcdoc="{{ $log->body }}" title="Email body"></iframe>
            </div>
        @endif
    </div>
@endsection