<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Palace extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'location',
        'capacity',
        'description',
        'price_per_hour',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function menu()
    {
        return $this->hasOne(Menu::class);
    }
} 