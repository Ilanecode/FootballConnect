<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PremiumBoost extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_profile_id',
        'amount',
        'currency',
        'reference',
        'status',
        'duration_days',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'paid_at' => 'datetime',
        ];
    }

    public function playerProfile()
    {
        return $this->belongsTo(PlayerProfile::class);
    }
}
