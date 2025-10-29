<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanSetting extends Model
{
    use HasFactory;
    protected $fillable = ['subscription_time', 'meals_count', 'delivery_way', 'protein_weight', 'carb_weight'];
    protected $casts = [
        'subscription_time' => 'array',
        'meals_count' => 'array',
        'delivery_way' => 'array',
        'protein_weight' => 'array',
        'carb_weight' => 'array',
    ];
}
