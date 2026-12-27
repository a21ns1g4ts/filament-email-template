<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Mail;

use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TemplatedEmailMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    /**
     * @param  array<string, mixed>  $variables
     */
    public function __construct(
        public EmailTemplate $template,
        public array $variables = [],
        public ?string $subjectOverride = null,
    ) {}

    public function envelope(): Envelope
    {
        $renderer = app(EmailTemplateRenderer::class);
        $rawSubject = $this->subjectOverride ?? $this->template->subject ?? $this->template->name;

        return new Envelope(
            subject: $renderer->renderString($rawSubject, $this->variables),
        );
    }

    public function content(): Content
    {
        $renderer = app(EmailTemplateRenderer::class);

        return new Content(
            htmlString: $renderer->render($this->template, $this->variables),
        );
    }
}
