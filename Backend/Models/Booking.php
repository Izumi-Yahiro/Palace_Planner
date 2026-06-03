<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'palace_id',
        'user_id',
        'date',
        'start_time',
        'end_time',
        'guest_count',
        'total_amount',
        'status',
    ];

    public function palace()
    {
        return $this->belongsTo(Palace::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
} 