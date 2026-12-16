@extends('universal-admin::layouts.app')

@section('title', $role->exists ? 'Edit Role' : 'Create Role')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">{{ $role->exists ? 'Edit Role' : 'Create Role' }}</h1>
            <p class="text-body-secondary mb-0">Tick what this role is allowed to do in each module.</p>
        </div>
        <a href="{{ route('universal-admin.roles.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <form method="POST"
          action="{{ $role->exists ? route('universal-admin.roles.update', $role) : route('universal-admin.roles.store') }}"
          novalidate>
        @csrf
        @if ($role->exists)
            @method('PUT')
        @endif

        <div class="card ua-card mb-4">
            <div class="card-body">
                <label for="name" class="form-label fw-medium">Role name</label>
                <input type="text" id="name" name="name" maxlength="60"
                       value="{{ old('name', $role->name) }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="e.g. Manager, Editor, Support" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="card ua-card mb-4">
            <div class="card-header">
                <h2 class="h6 mb-0">Permissions</h2>
            </div>

            @error('permissions.*')
                <div class="alert alert-danger m-3 mb-0">{{ $message }}</div>
            @enderror

            <div class="table-responsive">
                <table class="table ua-matrix align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Module</th>
                            @foreach ($columns as $column)
                                <th class="text-center">{{ ucfirst($column) }}</th>
                            @endforeach
                            <th class="text-center">
                                <div class="d-inline-flex align-items-center gap-2">
                                    All <input type="checkbox" class="form-check-input" data-ua-all aria-label="Select all">
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @php($checked = old('permissions', $selected))
                        @foreach ($modules as $key => $module)
                            <tr>
                                <td class="fw-medium">{{ $module['label'] }}</td>
                                @foreach ($columns as $column)
                                    <td class="text-center">
                                        @if (in_array($column, $module['actions'], true))
                                            @php($permission = "{$key}.{$column}")
                                            <input type="checkbox" class="form-check-input"
                                                   name="permissions[]" value="{{ $permission }}"
                                                   aria-label="{{ $module['label'] }} {{ $column }}"
                                                   @checked(in_array($permission, $checked, true))>
                                        @else
                                            <span class="text-body-tertiary">&mdash;</span>
                                        @endif
                                    </td>
                                @endforeach
                                <td class="text-center">
                                    <input type="checkbox" class="form-check-input" data-ua-row-all
                                           aria-label="Select all {{ $module['label'] }}">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> {{ $role->exists ? 'Save changes' : 'Create role' }}
            </button>
            <a href="{{ route('universal-admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        var table = document.querySelector('.ua-matrix');
        if (!table) return;

        var master = table.querySelector('[data-ua-all]');
        var rows = table.querySelectorAll('tbody tr');

        function boxes(scope) {
            return Array.prototype.slice.call(scope.querySelectorAll('input[name="permissions[]"]'));
        }

        function state(list, target) {
            var on = list.filter(function (b) { return b.checked; }).length;
            target.checked = list.length > 0 && on === list.length;
            target.indeterminate = on > 0 && on < list.length;
        }

        function syncRow(row) {
            state(boxes(row), row.querySelector('[data-ua-row-all]'));
        }

        function syncMaster() {
            state(boxes(table), master);
        }

        rows.forEach(function (row) {
            syncRow(row);

            row.querySelector('[data-ua-row-all]').addEventListener('change', function (e) {
                boxes(row).forEach(function (b) { b.checked = e.target.checked; });
                syncMaster();
            });

            boxes(row).forEach(function (b) {
                b.addEventListener('change', function () { syncRow(row); syncMaster(); });
            });
        });

        master.addEventListener('change', function (e) {
            boxes(table).forEach(function (b) { b.checked = e.target.checked; });
            rows.forEach(syncRow);
        });

        syncMaster();
    })();
</script>
@endpush