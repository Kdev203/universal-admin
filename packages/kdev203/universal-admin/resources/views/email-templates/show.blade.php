@extends('universal-admin::layouts.app')

@section('title', $template->name)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">
                {{ $template->name }}
                @unless ($template->is_active)
                    <span class="badge bg-secondary-subtle text-secondary fs-6 ms-1">Inactive</span>
                @endunless
            </h1>
            <p class="text-body-secondary mb-0">Slug: <code>{{ $template->slug }}</code></p>
        </div>
        <div class="d-flex gap-2">
            @can('email_templates.edit')
                <a href="{{ route('universal-admin.email-templates.edit', $template) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endcan
            <a href="{{ route('universal-admin.email-templates.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card ua-card">
                <div class="card-header">
                    <div class="text-body-secondary small">Subject (preview with sample data)</div>
                    <div class="fw-semibold">{{ $rendered['subject'] }}</div>
                </div>
                <div class="card-body">
                    <iframe class="ua-mail-frame" sandbox srcdoc="{{ $rendered['body'] }}" title="Email preview"></iframe>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            @can('email_templates.edit')
                <div class="card ua-card mb-4">
                    <div class="card-header"><h2 class="h6 mb-0">Send a test email</h2></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('universal-admin.email-templates.test', $template) }}" novalidate>
                            @csrf
                            <label for="to" class="form-label fw-medium">Send to</label>
                            <input type="email" id="to" name="to"
                                   value="{{ old('to', auth(config('universal-admin.guard'))->user()->email) }}"
                                   class="form-control mb-3 @error('to') is-invalid @enderror" required>
                            @error('to')<div class="invalid-feedback d-block mb-2">{{ $message }}</div>@enderror
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-send me-1"></i> Send test
                            </button>
                            <div class="form-text mt-2">Variables are filled with their own names, like [name].</div>
                        </form>
                    </div>
                </div>
            @endcan

            <div class="card ua-card">
                <div class="card-header"><h2 class="h6 mb-0">Variables</h2></div>
                <div class="card-body">
                    @foreach ($template->availableVariables() as $variable)
                        <div><code>@{{ {{ $variable }} }}</code></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection