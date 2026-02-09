<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_name',
        'hour_of_reservation',
    ];

    public function reservationists()
    {
        return $this->hasMany(Reservationist::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'reservationists');
    }
}