<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('artisan_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('contact_type', ['whatsapp', 'telephone', 'email']);
            $table->timestamps();

            $table->index('product_id');
            $table->index('artisan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_events');
    }
};