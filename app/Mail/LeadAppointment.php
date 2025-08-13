<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Cow\AdminSetup\Models\Config;
use Illuminate\Mail\Mailables\Address;

class LeadAppointment extends Mailable
{
    use Queueable, SerializesModels;

    public $config, $appointment, $client;

    /**
     * Create a new message instance.
     */
    public function __construct($appointment, $client)
    {
        $this->config = Config::first();
        $this->appointment = $appointment;
        $this->client = $client;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(setting('mail.mailers.smtp.username'), $this->config->name),
            subject: '[EXCEL SOLUTIONS] Novo agendamento no site',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.lead_appointment',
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
