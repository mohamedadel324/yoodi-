<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserSubscribe extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'plan_id', 'subscription_time','sub_days', 'meals_count', 'meals_count_number', 'delivery_way', 'weight', 'notes', 'total_price', 'status', 'carb_weight', 'protein_weight'];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

