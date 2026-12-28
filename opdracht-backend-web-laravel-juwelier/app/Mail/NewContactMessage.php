<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Melding aan de winkel dat er een nieuw contactbericht is.
 *
 * ShouldQueue: de mail wordt in de wachtrij gezet en door de queue-worker
 * verstuurd. De bezoeker hoeft dus niet te wachten op de mailserver, en
 * als die even plat ligt wordt het later automatisch opnieuw geprobeerd.
 */
class NewContactMessage extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /** Opnieuw proberen met oplopende wachttijd (1 min, 5 min, 15 min) */
    public int $tries = 4;

    /** @var list<int> */
    public array $backoff = [60, 300, 900];

    /** Bericht intussen al verwijderd in het beheerpaneel? Dan niets versturen. */
    public bool $deleteWhenMissingModels = true;

    public function __construct(public ContactMessage $contactMessage) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contactMessage->email, $this->contactMessage->name)],
            subject: 'Nieuw contactbericht: '.$this->contactMessage->subject,
        );
    }

    public function content(): Content
    {
        return new Content(text: 'mail.contact-message');
    }
}
