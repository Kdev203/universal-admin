@extends('universal-admin::layouts.app')

@section('title', $user->exists ? 'Edit User' : 'Create User')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">{{ $user->exists ? 'Edit User' : 'Create User' }}</h1>
            <p class="text-body-secondary mb-0">
                {{ $user->exists ? 'Update details, roles and status.' : 'Add a new person and choose what they can access.' }}
            </p>
        </div>
        <a href="{{ route('universal-admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <form method="POST"
          action="{{ $user->exists ? route('universal-admin.users.update', $user->getKey()) : route('universal-admin.users.store') }}"
          novalidate>
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card ua-card">
                    <div class="card-header"><h2 class="h6 mb-0">Account details</h2></div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="name" class="form-label fw-medium">Full name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="form-control @error('email') is-invalid @enderror" autocomplete="off" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-medium">Password</label>
                                <input type="password" id="password" name="password" autocomplete="new-password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       {{ $user->exists ? '' : 'required' }}>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">
                                        {{ $user->exists ? 'Leave blank to keep the current password.' : 'Minimum 8 characters.' }}
                                    </div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-medium">Confirm password</label>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       autocomplete="new-password" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="card ua-card mb-4">
                    <div class="card-header"><h2 class="h6 mb-0">Status</h2></div>
                    <div class="card-body">
                        <input type="hidden" name="is_active" value="0">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_active"
                                   name="is_active" value="1"
                                   @checked((bool) old('is_active', $user->exists ? $user->is_active : 1))>
                            <label class="form-check-label" for="is_active">Active (can sign in)</label>
                        </div>
                    </div>
                </div>

                <div class="card ua-card">
                    <div class="card-header"><h2 class="h6 mb-0">Roles</h2></div>
                    <div class="card-body">
                        @php($checked = old('roles', $selected))

                        @forelse ($roles as $roleName)
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="roles[]"
                                       id="role_{{ $loop->index }}" value="{{ $roleName }}"
                                       @checked(in_array($roleName, $checked, true))>
                                <label class="form-check-label" for="role_{{ $loop->index }}">{{ $roleName }}</label>
                            </div>
                        @empty
                            <p class="text-body-secondary mb-0">No roles available. Create one first.</p>
                        @endforelse

                        @error('roles.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> {{ $user->exists ? 'Save changes' : 'Create user' }}
            </button>
            <a href="{{ route('universal-admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection