<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'reservation_id',
        'special_guest_id',
        'number_of_guests',
    ];

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function specialGuest()
    {
        return $this->belongsTo(User::class, 'special_guest_id');
    }
}
