@extends('universal-admin::layouts.app')

@section('title', 'Email Templates')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h1 class="ua-page-title">Email Templates</h1>
            <p class="text-body-secondary mb-0">Reusable emails with variables like <code>@{{ name }}</code>.</p>
        </div>

        @can('email_templates.create')
            <a href="{{ route('universal-admin.email-templates.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i> New Template
            </a>
        @endcan
    </div>

    <div class="card ua-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Template</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($templates as $template)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $template->name }}</div>
                                <code class="small">{{ $template->slug }}</code>
                            </td>
                            <td class="text-body-secondary">{{ \Illuminate\Support\Str::limit($template->subject, 60) }}</td>
                            <td>
                                @if ($template->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                @endif
                            </td>
                            <td class="text-body-secondary text-nowrap">{{ $template->updated_at?->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('universal-admin.email-templates.show', $template) }}"
                                   class="btn btn-sm btn-outline-secondary" title="Preview and test">
                                    <i class="bi bi-eye"></i>
                                </a>

                                @can('email_templates.edit')
                                    <a href="{{ route('universal-admin.email-templates.edit', $template) }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                @endcan

                                @can('email_templates.delete')
                                    <form method="POST" action="{{ route('universal-admin.email-templates.destroy', $template) }}"
                                          class="d-inline" onsubmit="return confirm('Delete this template?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-body-secondary py-5">No templates yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection