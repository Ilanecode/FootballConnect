<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PlayerShortlisted extends Notification
{
    use Queueable;

    public $recruiter;

    public function __construct(User $recruiter)
    {
        $this->recruiter = $recruiter;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'shortlist_added',
            'title' => 'Ajout aux favoris',
            'message' => $this->recruiter->name . ' a ajouté votre profil à sa shortlist !',
            'action_url' => null,
        ];
    }
}
