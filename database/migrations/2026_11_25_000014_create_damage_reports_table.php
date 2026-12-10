<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('item_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $table->enum('severity', ['minor', 'moderate', 'severe', 'lost'])->default('minor');
            $table->text('description');
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->string('evidence_photo_path')->nullable();
            $table->enum('status', ['reported', 'acknowledged', 'disputed', 'resolved'])->default('reported');
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('damage_reports');
    }
};
