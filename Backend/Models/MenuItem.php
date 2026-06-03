<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'name',
        'description',
        'price',
        'category',
    ];

    public const CATEGORY_VEG = 'veg';
    public const CATEGORY_NON_VEG = 'non-veg';
    public const CATEGORY_CUSTOM = 'custom';
    public static function categories()
    {
        return [
            self::CATEGORY_VEG,
            self::CATEGORY_NON_VEG,
            self::CATEGORY_CUSTOM,
        ];
    }

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
} 