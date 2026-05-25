<?php

namespace App\Mail;

use App\Models\Invitation;
use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invitation $invitation;
    public Guest $guest;

    public function __construct(Invitation $invitation, Guest $guest)
    {
        $this->invitation = $invitation;
        $this->guest = $guest;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Undangan Pernikahan {$this->invitation->groom_name} & {$this->invitation->bride_name}",
        );
    }

    public function content(): Content
    {
        $url = route('invitations.show', $this->invitation->slug);

        return new Content(
            htmlString: view('emails.invitation', [
                'invitation' => $this->invitation,
                'guest' => $this->guest,
                'url' => $url,
            ])->render(),
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
