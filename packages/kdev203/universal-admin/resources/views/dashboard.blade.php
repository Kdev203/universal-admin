@extends('universal-admin::layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Dashboard</h1>
            <p class="text-body-secondary mb-0">Welcome back, here is what's happening today.</p>
        </div>
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Quick Action</button>
    </div>

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card ua-card h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <span class="ua-stat-icon bg-{{ $stat['color'] }}-subtle text-{{ $stat['color'] }}">
                            <i class="bi {{ $stat['icon'] }}"></i>
                        </span>
                        <div>
                            <div class="text-body-secondary small">{{ $stat['label'] }}</div>
                            <div class="fs-4 fw-bold lh-1 mt-1">{{ $stat['value'] }}</div>
                        </div>
                        <span class="badge bg-{{ $stat['color'] }}-subtle text-{{ $stat['color'] }} ms-auto">{{ $stat['trend'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card ua-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="h6 mb-0">Recent Activity</h2>
            <a href="#" class="small text-decoration-none">View all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Action</th>
                        <th>Module</th>
                        <th class="text-end">Time</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Admin</td><td>Logged in</td><td><span class="badge text-bg-light">Security</span></td><td class="text-end text-body-secondary">Just now</td></tr>
                    <tr><td>Admin</td><td>Updated settings</td><td><span class="badge text-bg-light">Settings</span></td><td class="text-end text-body-secondary">10 min ago</td></tr>
                    <tr><td>Admin</td><td>Created role</td><td><span class="badge text-bg-light">Roles</span></td><td class="text-end text-body-secondary">1 hr ago</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection