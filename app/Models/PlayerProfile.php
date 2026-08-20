<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'is_public',
        'date_of_birth',
        'nationality',
        'second_nationality',
        'position_main',
        'position_secondary',
        'strong_foot',
        'height',
        'weight',
        'bio',
        'technical_qualities',
        'city',
        'country_of_residence',
        'current_club',
        'current_level',
        'availability',
        'youtube_link',
        'instagram_link',
        'avatar',
        'is_premium',
        'premium_expires_at',
        'profile_views',
        'phone',
        'current_club_matches',
        'current_club_goals',
        'current_club_assists',
        'behavioral_qualities',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'height' => 'decimal:2',
            'weight' => 'decimal:2',
            'is_public' => 'boolean',
            'is_premium' => 'boolean',
            'premium_expires_at' => 'datetime',
        ];
    }

    // ------- Relations -------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function clubHistories()
    {
        return $this->hasMany(ClubHistory::class);
    }

    public function videos()
    {
        return $this->hasMany(Video::class);
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function shortlistedBy()
    {
        return $this->hasMany(Shortlist::class);
    }

    public function premiumBoosts()
    {
        return $this->hasMany(PremiumBoost::class);
    }

    // ------- Helpers -------

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    /**
     * technical_qualities est stocké en JSON brut (json_encode manuel côté
     * contrôleur) : cet accesseur le décode sans passer par un cast Eloquent
     * pour éviter un double-encodage lors des mises à jour.
     */
    public function getTechnicalQualitiesArrayAttribute(): array
    {
        if (blank($this->technical_qualities)) {
            return [];
        }

        return is_array($this->technical_qualities)
            ? $this->technical_qualities
            : (json_decode($this->technical_qualities, true) ?? []);
    }

    public function getBehavioralQualitiesArrayAttribute(): array
    {
        if (blank($this->behavioral_qualities)) {
            return [];
        }

        return is_array($this->behavioral_qualities)
            ? $this->behavioral_qualities
            : (json_decode($this->behavioral_qualities, true) ?? []);
    }

    public function isCurrentlyPremium(): bool
    {
        return $this->is_premium && $this->premium_expires_at && $this->premium_expires_at->isFuture();
    }
}
