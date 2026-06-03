<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'palace_id',
        'name',
        'description',
    ];

    public function palace()
    {
        return $this->belongsTo(Palace::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
} 