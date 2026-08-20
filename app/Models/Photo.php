<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_profile_id',
        'path',
        'caption',
    ];

    public function playerProfile()
    {
        return $this->belongsTo(PlayerProfile::class);
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
