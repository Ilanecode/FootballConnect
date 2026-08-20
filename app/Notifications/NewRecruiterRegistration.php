<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewRecruiterRegistration extends Notification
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
            'type' => 'new_recruiter',
            'title' => 'Nouveau recruteur inscrit',
            'message' => 'Le recruteur ' . $this->recruiter->name . ' vient de s\'inscrire et est en attente de validation.',
            'action_url' => route('admin.moderation.recruiters'),
        ];
    }
}
