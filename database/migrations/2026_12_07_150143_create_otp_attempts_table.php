<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('otp_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('purpose', 20)->default('register');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('window_start')->nullable();
            $table->timestamp('banned_until')->nullable();
            $table->string('otp_code', 6)->nullable();
            $table->timestamp('otp_expires_at')->nullable();
            $table->boolean('verified')->default(false);
            $table->json('pending_data')->nullable();
            $table->timestamps();
            $table->unique(['email', 'purpose']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('otp_attempts');
    }
};
