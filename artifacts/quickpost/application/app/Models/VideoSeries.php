<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoSeries extends Model
{
    const STATUS_ACTIVE    = 1;
    const STATUS_PAUSED    = 0;
    const STATUS_CANCELLED = 2;

    protected $fillable = [
        'user_id', 'name', 'topic', 'content_style', 'voice_tone',
        'visual_style', 'caption_style', 'effects', 'platforms',
        'video_duration', 'publish_time', 'status',
    ];

    protected $casts = [
        'effects'   => 'array',
        'platforms' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function episodes()
    {
        return $this->hasMany(VideoSeriesEpisode::class, 'series_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function latestEpisode()
    {
        return $this->hasOne(VideoSeriesEpisode::class, 'series_id')->latestOfMany('episode_number');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_ACTIVE    => 'Active',
            self::STATUS_PAUSED    => 'Paused',
            self::STATUS_CANCELLED => 'Cancelled',
            default                => 'Unknown',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_ACTIVE    => '<span class="badge badge--success">Active</span>',
            self::STATUS_PAUSED    => '<span class="badge badge--warning">Paused</span>',
            self::STATUS_CANCELLED => '<span class="badge badge--danger">Cancelled</span>',
            default                => '<span class="badge badge--secondary">Unknown</span>',
        };
    }
}
