<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'gender',
        'profile_picture',
        'role',
        'date_of_birth',
        'city',
        'country',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isMember()
    {
        return $this->role === 'member';
    }

    public function isGuest()
    {
        return $this->role === 'guest';
    }
    
    public function reservationists()
    {
    return $this->hasMany(Reservationist::class);
    }

    public function reservations()
    {
    return $this->belongsToMany(Reservation::class, 'reservationists');
    }
    public function events()
{
    return $this->hasMany(Event::class, 'member_id');
}

public function eventsAsGuest()
{
    return $this->hasMany(Event::class, 'special_guest_id');
}
}