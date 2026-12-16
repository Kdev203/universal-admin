@extends('universal-admin::layouts.app')

@section('title', 'Roles & Permissions')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Roles &amp; Permissions</h1>
            <p class="text-body-secondary mb-0">Control what each role can see and do.</p>
        </div>

        @can('roles.create')
            <a href="{{ route('universal-admin.roles.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Role
            </a>
        @endcan
    </div>

    <div class="card ua-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Permissions</th>
                        <th>Users</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        @php
                            $system = $role->name === config('universal-admin.super_admin_role');
                        @endphp
                        <tr>
                            <td>
                                <span class="fw-semibold">{{ $role->name }}</span>
                                @if ($system)
                                    <span class="badge text-bg-primary ms-2">System</span>
                                @endif
                            </td>
                            <td>
                                @if ($system)
                                    <span class="badge bg-success-subtle text-success">Full access</span>
                                @else
                                    <span class="badge text-bg-light">{{ $role->permissions_count }} permissions</span>
                                @endif
                            </td>
                            <td>{{ $role->users_count }}</td>
                            <td class="text-end">
                                @unless ($system)
                                    @can('roles.edit')
                                        <a href="{{ route('universal-admin.roles.edit', $role) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                    @endcan

                                    @can('roles.delete')
                                        <form method="POST" action="{{ route('universal-admin.roles.destroy', $role) }}"
                                              class="d-inline" onsubmit="return confirm('Delete this role?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endcan
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-body-secondary py-5">No roles yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection