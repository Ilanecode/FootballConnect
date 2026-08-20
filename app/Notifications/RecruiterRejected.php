<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RecruiterRejected extends Notification
{
    use Queueable;

    public User $recruiter;
    public string $reason;

    public function __construct(User $recruiter, string $reason)
    {
        $this->recruiter = $recruiter;
        $this->reason    = $reason;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'       => 'recruiter_rejected',
            'title'      => '❌ Demande refusée',
            'message'    => 'Votre demande d\'inscription en tant que recruteur a été refusée. Motif : ' . $this->reason,
            'action_url' => route('auth.register-recruiter'),
        ];
    }
}
