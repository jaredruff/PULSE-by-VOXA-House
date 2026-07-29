<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoSeriesEpisode extends Model
{
    const STATUS_PENDING    = 0;
    const STATUS_GENERATING = 1;
    const STATUS_READY      = 2;
    const STATUS_PUBLISHED  = 3;
    const STATUS_FAILED     = 4;
    const STATUS_REVIEW     = 5;

    protected $fillable = [
        'series_id', 'episode_number', 'script', 'audio_url', 'image_urls',
        'video_url', 'shotstack_render_id', 'status', 'scheduled_at',
        'published_at', 'error_message',
    ];

    protected $casts = [
        'image_urls'   => 'array',
        'scheduled_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function series()
    {
        return $this->belongsTo(VideoSeries::class, 'series_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_PENDING    => 'Pending',
            self::STATUS_GENERATING => 'Generating',
            self::STATUS_READY      => 'Ready',
            self::STATUS_PUBLISHED  => 'Published',
            self::STATUS_FAILED     => 'Failed',
            self::STATUS_REVIEW     => 'Review Script',
            default                 => 'Unknown',
        };
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ((int) $this->status) {
            self::STATUS_PENDING    => '<span class="badge badge--secondary">Pending</span>',
            self::STATUS_GENERATING => '<span class="badge badge--info">Generating</span>',
            self::STATUS_READY      => '<span class="badge badge--success">Ready</span>',
            self::STATUS_PUBLISHED  => '<span class="badge badge--primary">Published</span>',
            self::STATUS_FAILED     => '<span class="badge badge--danger">Failed</span>',
            self::STATUS_REVIEW     => '<span class="badge badge--warning">Review Script</span>',
            default                 => '<span class="badge badge--secondary">Unknown</span>',
        };
    }
}
