<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    protected static function booted(): void
    {
        static::saved(function (SupportMessage $message) {
            SparkTicketEvent::create(['support_ticket_id' => $message->support_ticket_id]);
        });

        static::deleted(function (SupportMessage $message) {
            SparkTicketEvent::create(['support_ticket_id' => $message->support_ticket_id]);
        });
    }

    public function ticket(){
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id', 'id');
    }

    public function admin(){
        return $this->belongsTo(Admin::class, 'admin_id', 'id');
    }

    public function attachments()
    {
        return $this->hasMany(SupportAttachment::class,'support_message_id','id');
    }
}
