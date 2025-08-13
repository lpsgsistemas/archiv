<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Cow\AdminSetup\Models\Config;
use Illuminate\Mail\Mailables\Address;

class ConfirmAppointment extends Mailable
{
    use Queueable, SerializesModels;

    public $config, $appointment;

    /**
     * Create a new message instance.
     */
    public function __construct($appointment)
    {
        $this->config = Config::first();
        $this->appointment = $appointment;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(setting('mail.mailers.smtp.username'), $this->config->name),
            subject: '[EXCEL SOLUTIONS] Confirmação de agendamento',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.confirm_appointment',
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
