<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'image', 'description', 'price'];
    public function meals()
    {
        return $this->hasMany(Meal::class);
    }
}
