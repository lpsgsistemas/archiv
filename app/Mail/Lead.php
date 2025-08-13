<?php

namespace App\Mail;

use Cow\AdminSetup\Models\Config;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class Lead extends Mailable
{
    use Queueable, SerializesModels;

    public $config, $type, $form;

    /**
     * Create a new message instance.
     */
    public function __construct($type, $form)
    {
        $this->config = Config::first();
        $this->type = $type;
        $this->form = $form;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(setting('mail.mailers.smtp.username'), $this->config->name),
            subject: '[EXCEL SOLUTIONS] Novo cadastro de lead',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.lead',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
