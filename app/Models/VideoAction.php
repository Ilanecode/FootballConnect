<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VideoAction extends Model
{
    use HasFactory;

    protected $fillable = [
        'video_id',
        'timestamp_seconds',
        'action_type',
        'label'
    ];

    public function video()
    {
        return $this->belongsTo(Video::class);
    }

    /**
     * Retourne le timestamp formaté mm:ss
     * Nommé formattedTime (et non "timestamps") pour éviter le conflit
     * avec la propriété Eloquent $timestamps.
     */
    public function getFormattedTimeAttribute(): string
    {
        $minutes = floor($this->timestamp_seconds / 60);
        $seconds = $this->timestamp_seconds % 60;
        return sprintf('%02d:%02d', $minutes, $seconds);
    }
}
