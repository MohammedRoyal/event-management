<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventBooking extends Model
{
    protected $fillable = [
        'ticket_number',
        'event_id',
        'user_name',
        'user_email',
        'status',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
