<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparkMessageLink extends Model
{
    protected $fillable = [
        'support_ticket_id',
        'support_message_id',
        'external_message_id',
        'sender_name',
    ];

    public function supportMessage()
    {
        return $this->belongsTo(SupportMessage::class);
    }

    public function supportTicket()
    {
        return $this->belongsTo(SupportTicket::class);
    }
}