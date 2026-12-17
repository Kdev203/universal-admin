<?php

namespace Kdev203\UniversalAdmin\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Kdev203\UniversalAdmin\Models\EmailTemplate;

class TemplateMail extends Mailable
{
    /** Email log me template ka naam dikhane ke liye (public property = mail event data me aati hai) */
    public string $templateSlug;

    protected array $rendered;

    /**
     * @param string|EmailTemplate $template  Template ka slug (sirf active chalega) ya model
     * @param array                $data      Variables: ['name' => 'Dev', ...]
     */
    public function __construct(string|EmailTemplate $template, array $data = [])
    {
        if (is_string($template)) {
            $template = EmailTemplate::where('slug', $template)
                ->where('is_active', true)
                ->firstOrFail();
        }

        $this->templateSlug = $template->slug;
        $this->rendered = $template->render($data);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->rendered['subject']);
    }

    public function content(): Content
    {
        return new Content(htmlString: $this->rendered['body']);
    }
}