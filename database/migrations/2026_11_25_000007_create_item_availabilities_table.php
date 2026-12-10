<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_availabilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->boolean('is_available')->default(true);
            $table->string('reason')->nullable();
            $table->timestamps();

            $table->unique(['item_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('item_availabilities');
    }
};
