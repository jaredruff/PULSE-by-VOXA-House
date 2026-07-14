<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionPlanSubmission extends Model
{
    const LEAD_STATUS_NEW       = 'new';
    const LEAD_STATUS_CONTACTED = 'contacted';
    const LEAD_STATUS_CLOSED    = 'closed';

    protected $fillable = [
        'email',
        'q1',
        'q2',
        'q3',
        'q4',
        'q5',
        'pdf_path',
        'email_sent',
        'status',
        'lead_status',
    ];

    protected $casts = [
        'email_sent' => 'boolean',
    ];

    public function isOrphaned(): bool
    {
        return $this->status === 'pending'
            && !$this->pdf_path
            && $this->created_at->lt(now()->subHour());
    }

    public static function leadStatuses(): array
    {
        return [
            self::LEAD_STATUS_NEW       => 'New',
            self::LEAD_STATUS_CONTACTED => 'Contacted',
            self::LEAD_STATUS_CLOSED    => 'Closed',
        ];
    }
}
