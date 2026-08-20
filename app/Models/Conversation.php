<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_id',
        'recruiter_id',
    ];

    public function player()
    {
        return $this->belongsTo(User::class, 'player_id');
    }

    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Dernier message de la conversation (utilisé dans la liste des conversations).
     */
    public function lastMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }
}
