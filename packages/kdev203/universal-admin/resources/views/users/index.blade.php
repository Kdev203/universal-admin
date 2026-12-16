@extends('universal-admin::layouts.app')

@section('title', 'Users')

@section('content')
    @php
        $superRole = config('universal-admin.super_admin_role');
        $me = auth(config('universal-admin.guard'))->user();
        $meIsSuper = $me->hasRole($superRole);
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Users</h1>
            <p class="text-body-secondary mb-0">Manage who can sign in and what they can do.</p>
        </div>

        @can('users.create')
            <a href="{{ route('universal-admin.users.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New User
            </a>
        @endcan
    </div>

    <div class="card ua-card">
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('universal-admin.users.index') }}" class="row g-2">
                <div class="col-12 col-md-5">
                    <input type="search" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Search by name or email...">
                </div>
                <div class="col-6 col-md-3">
                    <select name="role" class="form-select">
                        <option value="">All roles</option>
                        @foreach ($roles as $roleName)
                            <option value="{{ $roleName }}" @selected($role === $roleName)>{{ $roleName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Any status</option>
                        <option value="active" @selected($status === 'active')>Active</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('universal-admin.users.index') }}" class="btn btn-outline-secondary" title="Reset">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        @php
                            $isSelf = $user->getKey() === $me->getKey();
                            $canManage = $meIsSuper || ! $user->hasRole($superRole);
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <span class="ua-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    <div class="lh-sm">
                                        <div class="fw-semibold">
                                            {{ $user->name }}
                                            @if ($isSelf)
                                                <span class="badge text-bg-light ms-1">You</span>
                                            @endif
                                        </div>
                                        <div class="text-body-secondary small">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @forelse ($user->roles as $userRole)
                                    <span class="badge {{ $userRole->name === $superRole ? 'text-bg-primary' : 'text-bg-light' }}">
                                        {{ $userRole->name }}
                                    </span>
                                @empty
                                    <span class="text-body-tertiary">&mdash;</span>
                                @endforelse
                            </td>
                            <td>
                                @if ($user->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                @endif
                            </td>
                            <td class="text-body-secondary">{{ $user->created_at?->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                @if ($canManage)
                                    @can('users.edit')
                                        @unless ($isSelf)
                                            <form method="POST" action="{{ route('universal-admin.users.status', $user->getKey()) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-secondary"
                                                        title="{{ $user->is_active ? 'Deactivate' : 'Activate' }}">
                                                    <i class="bi {{ $user->is_active ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                                </button>
                                            </form>
                                        @endunless

                                        <a href="{{ route('universal-admin.users.edit', $user->getKey()) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                    @endcan

                                    @can('users.delete')
                                        @unless ($isSelf)
                                            <form method="POST" action="{{ route('universal-admin.users.destroy', $user->getKey()) }}"
                                                  class="d-inline" onsubmit="return confirm('Delete this user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endunless
                                    @endcan
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">No users found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span class="text-body-secondary small">
                    Showing {{ $users->firstItem() }}&ndash;{{ $users->lastItem() }} of {{ $users->total() }}
                </span>
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection