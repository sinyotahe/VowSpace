<?php

namespace App\Notifications;

use App\Mail\InvitationMail;
use App\Models\Invitation;
use App\Models\Guest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class GuestInvitation extends Notification
{
    use Queueable;

    public Invitation $invitation;
    public Guest $guest;

    public function __construct(Invitation $invitation, Guest $guest)
    {
        $this->invitation = $invitation;
        $this->guest = $guest;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable)
    {
        return new InvitationMail($this->invitation, $this->guest);
    }
}
