<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_profile_id',
        'title',
        'description',
        'video_type',
        'video_path',
        'youtube_url',
        'thumbnail',
        'category',
        'is_approved',
        'views_count',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }

    public function playerProfile()
    {
        return $this->belongsTo(PlayerProfile::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function actions()
    {
        return $this->hasMany(VideoAction::class)->orderBy('timestamp_seconds', 'asc');
    }

    public function likes()
    {
        return $this->morphMany(Like::class, 'likeable');
    }
}
