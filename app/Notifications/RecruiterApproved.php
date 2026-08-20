<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RecruiterApproved extends Notification
{
    use Queueable;

    public User $recruiter;

    public function __construct(User $recruiter)
    {
        $this->recruiter = $recruiter;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'type'       => 'recruiter_approved',
            'title'      => '✅ Compte approuvé !',
            'message'    => 'Félicitations ' . $this->recruiter->name . ' ! Votre compte recruteur a été validé. Vous pouvez maintenant accéder à Football Connect.',
            'action_url' => route('recruiter.dashboard'),
        ];
    }
}
