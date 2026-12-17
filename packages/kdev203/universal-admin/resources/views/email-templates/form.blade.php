@extends('universal-admin::layouts.app')

@section('title', $template->exists ? 'Edit Email Template' : 'New Email Template')

@section('content')
    @php
        $oldVariables = old('variables', $template->variables ?? []);
        $variablesValue = is_array($oldVariables) ? implode(', ', $oldVariables) : $oldVariables;
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">{{ $template->exists ? 'Edit Email Template' : 'New Email Template' }}</h1>
            <p class="text-body-secondary mb-0">Write the email once, reuse it with different data.</p>
        </div>
        <a href="{{ route('universal-admin.email-templates.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    <form method="POST"
          action="{{ $template->exists ? route('universal-admin.email-templates.update', $template) : route('universal-admin.email-templates.store') }}"
          novalidate>
        @csrf
        @if ($template->exists)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <div class="card ua-card">
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-medium">Name</label>
                                <input type="text" id="name" name="name" maxlength="150"
                                       value="{{ old('name', $template->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="slug" class="form-label fw-medium">Slug</label>
                                <input type="text" id="slug" name="slug" maxlength="100"
                                       value="{{ old('slug', $template->slug) }}"
                                       class="form-control ua-code @error('slug') is-invalid @enderror"
                                       placeholder="welcome" {{ $template->exists ? 'readonly' : 'required' }}>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">
                                        {{ $template->exists ? 'The slug cannot be changed after creation.' : 'Used in code, e.g. new TemplateMail(\'welcome\').' }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label fw-medium">Subject</label>
                            <input type="text" id="subject" name="subject" maxlength="255"
                                   value="{{ old('subject', $template->subject) }}"
                                   class="form-control @error('subject') is-invalid @enderror" required>
                            @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="body" class="form-label fw-medium">Body (HTML)</label>
                            <textarea id="body" name="body" rows="14"
                                      class="form-control ua-code @error('body') is-invalid @enderror"
                                      required>{{ old('body', $template->body) }}</textarea>
                            @error('body')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div>
                            <label for="variables" class="form-label fw-medium">Custom variables</label>
                            <input type="text" id="variables" name="variables"
                                   value="{{ $variablesValue }}"
                                   class="form-control ua-code @error('variables') is-invalid @enderror @error('variables.*') is-invalid @enderror"
                                   placeholder="name, order_id, reset_link">
                            @error('variables')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @error('variables.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Comma separated. Use them in the subject or body as <code>@{{ name }}</code>.</div>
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
                                   @checked((bool) old('is_active', $template->is_active))>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                        <div class="form-text">Inactive templates cannot be sent by slug.</div>
                    </div>
                </div>

                <div class="card ua-card">
                    <div class="card-header"><h2 class="h6 mb-0">Built-in variables</h2></div>
                    <div class="card-body">
                        @foreach ($builtIn as $variable)
                            <div><code>@{{ {{ $variable }} }}</code></div>
                        @endforeach
                        <div class="form-text mt-2">Always available in every template.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i> {{ $template->exists ? 'Save changes' : 'Create template' }}
            </button>
            <a href="{{ route('universal-admin.email-templates.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
@endsection