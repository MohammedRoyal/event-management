<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Event extends Model
{ 
     use LogsActivity;
    protected $fillable = [
        'event_title',
        'event_description',
        'event_date',
        'event_location',
        'event_seat',
        'event_image',
    ];

    public function eventBookings()
    {
        return $this->hasMany(EventBooking::class);
    }
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['event_title','event_description','event_date','event_location','event_seat'])
            ->logOnlyDirty()
            ->useLogName('event');
    }
    
}
