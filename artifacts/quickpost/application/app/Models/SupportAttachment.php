<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportAttachment extends Model
{
    protected static function booted(): void
    {
        $emitTicketChange = function (SupportAttachment $attachment) {
            $ticketId = $attachment->supportMessage?->support_ticket_id;
            if ($ticketId) {
                SparkTicketEvent::create(['support_ticket_id' => $ticketId]);
            }
        };

        static::saved($emitTicketChange);
        static::deleted($emitTicketChange);
    }

    public function supportMessage()
    {
        return $this->belongsTo(SupportMessage::class,'support_message_id');
    }
}
