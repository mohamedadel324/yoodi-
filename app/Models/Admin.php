<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'can_access_admin_panel',
        'can_access_user_panel',
        'can_access_payment_panel',
        'can_access_plan_panel',
        'can_access_report_panel',
        'can_access_plan_setting_panel',
        'can_access_user_subscribe_panel',
        'can_access_promo_code_panel',
        'can_access_inventory_panel',
        'can_access_contact_panel',
        'can_access_order_meal_panel',
        'can_access_meal_panel',
        'can_access_maps_panel'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'email_verified_at' => 'datetime',
    ];
}
