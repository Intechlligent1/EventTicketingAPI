<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendee extends Model
{
    /** @use HasFactory<\Database\Factories\AttendeeFactory> */
    use HasFactory;

    protected $guarded = [];

    public function booking(){
        return $this->belongsTo(Booking::class);
    }

    public function ticket(){
        return $this->belongsTo(Ticket::class);
    }
}
