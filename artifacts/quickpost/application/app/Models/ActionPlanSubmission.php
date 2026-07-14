<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActionPlanSubmission extends Model
{
    protected $fillable = [
        'email',
        'q1',
        'q2',
        'q3',
        'q4',
        'q5',
        'pdf_path',
        'email_sent',
    ];

    protected $casts = [
        'email_sent' => 'boolean',
    ];
}
