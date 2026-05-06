<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id', 'destination_id', 'booking_date', 'guests_count', 'status', 'notes'
];

    // الحجز ده يخص مسافر واحد
    public function user() {
        return $this->belongsTo(User::class);
    }

    // الحجز ده لوجهة واحدة
    public function destination() {
        return $this->belongsTo(Destination::class);
    }
}