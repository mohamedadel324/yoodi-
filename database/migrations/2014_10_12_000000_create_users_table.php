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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->unique();
            $table->string('address')->nullable();
            $table->longText('profile_image')->nullable();
            $table->date('subscription_end_date')->nullable();
            $table->string('otp')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->text('reset_token')->nullable();
            $table->date('subscription_start_date')->nullable();
                                    $table->text('today')->nullable();

                        $table->text('tommorow')->nullable();
                        $table->string('status')->default('active');
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
