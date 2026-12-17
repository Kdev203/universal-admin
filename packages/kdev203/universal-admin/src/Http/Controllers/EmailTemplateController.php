<?php

namespace Kdev203\UniversalAdmin\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Mail;
use Kdev203\UniversalAdmin\Http\Requests\EmailTemplateRequest;
use Kdev203\UniversalAdmin\Mail\TemplateMail;
use Kdev203\UniversalAdmin\Models\EmailTemplate;
use Kdev203\UniversalAdmin\Support\TemplateRenderer;

class EmailTemplateController implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('can:email_templates.view', only: ['index', 'show']),
            new Middleware('can:email_templates.create', only: ['create', 'store']),
            new Middleware('can:email_templates.edit', only: ['edit', 'update', 'test']),
            new Middleware('can:email_templates.delete', only: ['destroy']),
        ];
    }

    public function index(): View
    {
        $templates = EmailTemplate::query()->orderBy('name')->get();

        return view('universal-admin::email-templates.index', compact('templates'));
    }

    public function create(): View
    {
        $template = new EmailTemplate(['is_active' => true]);

        return view('universal-admin::email-templates.form', [
            'template' => $template,
            'builtIn' => array_keys(TemplateRenderer::globals()),
        ]);
    }

    public function store(EmailTemplateRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $template = EmailTemplate::create([
            'slug' => $data['slug'],
            'name' => $data['name'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'variables' => $data['variables'] ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('universal-admin.email-templates.show', $template)
            ->with('success', "Template \"{$template->name}\" created.");
    }

    public function show(EmailTemplate $emailTemplate): View
    {
        return view('universal-admin::email-templates.show', [
            'template' => $emailTemplate,
            'rendered' => $emailTemplate->render($emailTemplate->sampleData()),
        ]);
    }

    public function edit(EmailTemplate $emailTemplate): View
    {
        return view('universal-admin::email-templates.form', [
            'template' => $emailTemplate,
            'builtIn' => array_keys(TemplateRenderer::globals()),
        ]);
    }

    public function update(EmailTemplateRequest $request, EmailTemplate $emailTemplate): RedirectResponse
    {
        $data = $request->validated();

        // Slug code me use hota hai, isliye banne ke baad badalta nahi
        $emailTemplate->update([
            'name' => $data['name'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'variables' => $data['variables'] ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('universal-admin.email-templates.show', $emailTemplate)
            ->with('success', "Template \"{$emailTemplate->name}\" updated.");
    }

    public function destroy(EmailTemplate $emailTemplate): RedirectResponse
    {
        $name = $emailTemplate->name;
        $emailTemplate->delete();

        return redirect()
            ->route('universal-admin.email-templates.index')
            ->with('success', "Template \"{$name}\" deleted.");
    }

    public function test(Request $request, EmailTemplate $emailTemplate): RedirectResponse
    {
        $to = $request->validate(['to' => ['required', 'email']])['to'];

        try {
            $sent = Mail::to($to)->send(new TemplateMail($emailTemplate, $emailTemplate->sampleData()));
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Could not send the test email: ' . $e->getMessage());
        }

        // send() null deta hai jab mail cancel hui (Settings me email off)
        if ($sent === null) {
            return back()->with('error', 'Email sending is turned off in Settings, so the test email was blocked.');
        }

        return back()->with('success', "Test email sent to {$to}.");
    }
}