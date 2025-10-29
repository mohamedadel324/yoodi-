<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'mapLayers',
    ];
    protected $casts = [
        'mapLayers' => 'array',
    ];
}
