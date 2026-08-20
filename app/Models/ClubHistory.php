<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClubHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_profile_id',
        'club_name',
        'level',
        'start_year',
        'end_year',
        'is_current',
        'achievements',
        'matches_played',
        'goals',
        'assists',
    ];

    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
        ];
    }

    public function playerProfile()
    {
        return $this->belongsTo(PlayerProfile::class);
    }
}
