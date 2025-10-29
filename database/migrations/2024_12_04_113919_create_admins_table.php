<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->boolean('can_access_admin_panel');
            $table->boolean('can_access_user_panel');
            $table->boolean('can_access_payment_panel');
            $table->boolean('can_access_plan_panel');
            $table->boolean('can_access_report_panel');
            $table->boolean('can_access_plan_setting_panel');
            $table->boolean('can_access_user_subscribe_panel');
            $table->boolean('can_access_promo_code_panel');
            $table->boolean('can_access_inventory_panel');
            $table->boolean('can_access_contact_panel');
            $table->boolean('can_access_order_meal_panel');
            $table->boolean('can_access_meal_panel');
                        $table->boolean('can_access_maps_panel');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
