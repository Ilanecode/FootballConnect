<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MediaLiked extends Notification
{
    use Queueable;

    public $recruiter;
    public $mediaType;

    public function __construct(User $recruiter, string $mediaType)
    {
        $this->recruiter = $recruiter;
        $this->mediaType = $mediaType; // 'photo' or 'vidéo'
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'media_liked',
            'title' => 'Nouveau Like',
            'message' => $this->recruiter->name . ' a aimé votre ' . $this->mediaType . '.',
            'action_url' => route('player.profile.edit'),
        ];
    }
}
