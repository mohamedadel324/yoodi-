<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Admin::create([
            'name' => 'admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'can_access_admin_panel' => true,
            'can_access_user_panel' => true,
            'can_access_payment_panel' => true,
            'can_access_plan_panel' => true,
            'can_access_report_panel' => true,
            'can_access_plan_setting_panel' => true,
            'can_access_user_subscribe_panel' => true,
            'can_access_promo_code_panel' => true,
            'can_access_inventory_panel' => true,
            'can_access_contact_panel' => true,
            'can_access_order_meal_panel' => true,
            'can_access_meal_panel' => true,
            'can_access_maps_panel' => true,
        ]);
    }
}
