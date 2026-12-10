<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price_per_day', 12, 2);
            $table->decimal('deposit_amount', 12, 2)->default(0);
            $table->enum('condition', ['new', 'like_new', 'good', 'fair'])->default('good');
            $table->string('location_city', 100);
            $table->text('location_address')->nullable();
            $table->enum('status', ['available', 'unavailable', 'suspended'])->default('available');
            $table->unsignedInteger('min_rental_days')->default(1);
            $table->unsignedInteger('max_rental_days')->default(30);
            $table->text('rules')->nullable();
            $table->unsignedBigInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['status', 'category_id']);
            $table->index('location_city');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
