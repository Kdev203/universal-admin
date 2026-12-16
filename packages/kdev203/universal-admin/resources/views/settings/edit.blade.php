@extends('universal-admin::layouts.app')

@section('title', 'Settings')

@section('content')
    @php($canEdit = auth(config('universal-admin.guard'))->user()->can('settings.edit'))

    <div class="mb-4">
        <h1 class="ua-page-title">Settings</h1>
        <p class="text-body-secondary mb-0">Configure how the application behaves.</p>
    </div>

    <form method="POST" action="{{ route('universal-admin.settings.update') }}" novalidate>
        @csrf
        @method('PUT')

        <fieldset @disabled(! $canEdit)>
            <div class="card ua-card mb-4">
                <div class="card-header">
                    <h2 class="h6 mb-0"><i class="bi bi-sliders me-2"></i>General</h2>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="app_name" class="form-label fw-medium">Site name</label>
                            <input type="text" id="app_name" name="app_name" maxlength="60"
                                   value="{{ old('app_name', $settings['app_name']) }}"
                                   class="form-control @error('app_name') is-invalid @enderror" required>
                            @error('app_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="timezone" class="form-label fw-medium">Timezone</label>
                            <select id="timezone" name="timezone" class="form-select @error('timezone') is-invalid @enderror">
                                @foreach ($timezones as $region => $zones)
                                    <optgroup label="{{ $region }}">
                                        @foreach ($zones as $value => $label)
                                            <option value="{{ $value }}" @selected(old('timezone', $settings['timezone']) === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                            </select>
                            @error('timezone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">
                                Time in selected zone: <strong id="tzPreview">&hellip;</strong>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-secondary mt-4 mb-0 d-flex align-items-center gap-2">
                        <i class="bi bi-clock-history"></i>
                        <span>
                            Current application time:
                            <strong>{{ now()->format('d M Y, h:i:s A') }}</strong>
                            ({{ config('app.timezone') }})
                        </span>
                    </div>
                </div>
            </div>

            <div class="card ua-card mb-4">
                <div class="card-header">
                    <h2 class="h6 mb-0"><i class="bi bi-envelope me-2"></i>Email</h2>
                </div>
                <div class="card-body">
                    <input type="hidden" name="mail_enabled" value="0">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" role="switch" id="mail_enabled"
                               name="mail_enabled" value="1"
                               @checked((bool) old('mail_enabled', $settings['mail_enabled']))>
                        <label class="form-check-label fw-medium" for="mail_enabled">Enable email sending</label>
                    </div>
                    <div class="form-text mb-4">
                        When off, no email leaves the application (password resets, notifications, everything).
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="mail_from_name" class="form-label fw-medium">From name</label>
                            <input type="text" id="mail_from_name" name="mail_from_name" maxlength="100"
                                   value="{{ old('mail_from_name', $settings['mail_from_name']) }}"
                                   class="form-control @error('mail_from_name') is-invalid @enderror">
                            @error('mail_from_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="mail_from_address" class="form-label fw-medium">From address</label>
                            <input type="email" id="mail_from_address" name="mail_from_address" maxlength="255"
                                   value="{{ old('mail_from_address', $settings['mail_from_address']) }}"
                                   class="form-control @error('mail_from_address') is-invalid @enderror">
                            @error('mail_from_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>
        </fieldset>

        @if ($canEdit)
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> Save settings
            </button>
        @else
            <div class="text-body-secondary small">
                <i class="bi bi-lock me-1"></i> You have view-only access to settings.
            </div>
        @endif
    </form>
@endsection

@push('scripts')
<script>
    (function () {
        var select = document.getElementById('timezone');
        var preview = document.getElementById('tzPreview');
        if (!select || !preview) return;

        function render() {
            try {
                preview.textContent = new Intl.DateTimeFormat('en-GB', {
                    timeZone: select.value,
                    dateStyle: 'medium',
                    timeStyle: 'medium'
                }).format(new Date());
            } catch (e) {
                preview.textContent = 'n/a';
            }
        }

        select.addEventListener('change', render);
        render();
        setInterval(render, 1000);
    })();
</script>
@endpush