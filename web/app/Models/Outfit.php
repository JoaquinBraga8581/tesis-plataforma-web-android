<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Outfit extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_url',
        'category',
        'season',
        'weather_condition',
        'weather_type',
        'color_palette',
        'price'
    ];

    protected $casts = [
        'price' => 'decimal:2'
    ];
}