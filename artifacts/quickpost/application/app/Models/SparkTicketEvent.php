<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparkTicketEvent extends Model
{
    protected $fillable = ['support_ticket_id'];

    public function ticket()
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}