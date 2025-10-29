<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    use HasFactory;
    protected $fillable = ['plan_id','name', 'image', 'description', 'calories' , 'protien' , 'carbs' , 'fat' ,'fiber', 'is_active'];
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
