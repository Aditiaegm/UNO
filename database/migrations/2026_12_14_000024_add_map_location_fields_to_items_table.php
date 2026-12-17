<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            if (! Schema::hasColumn('items', 'latitude')) {
                $table->decimal('latitude', 10, 7)->nullable()->after('location_address');
            }
            if (! Schema::hasColumn('items', 'longitude')) {
                $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            }
            if (! Schema::hasColumn('items', 'pickup_location')) {
                $table->text('pickup_location')->nullable()->after('longitude');
            }
            if (! Schema::hasColumn('items', 'location_description')) {
                $table->string('location_description', 255)->nullable()->after('pickup_location');
            }

            $table->index(['status', 'latitude', 'longitude'], 'items_status_coords_idx');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex('items_status_coords_idx');

            $cols = array_filter([
                Schema::hasColumn('items', 'latitude') ? 'latitude' : null,
                Schema::hasColumn('items', 'longitude') ? 'longitude' : null,
                Schema::hasColumn('items', 'pickup_location') ? 'pickup_location' : null,
                Schema::hasColumn('items', 'location_description') ? 'location_description' : null,
            ]);

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
