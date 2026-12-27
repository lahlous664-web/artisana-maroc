<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('artisan_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->decimal('price_mad', 10, 2)->default(0);
            $table->string('city', 100)->nullable();
            $table->string('image_url')->nullable();
            $table->enum('status', ['publié', 'brouillon'])->default('publié');
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index('artisan_id');
            $table->index('category_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};