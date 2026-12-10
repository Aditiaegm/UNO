<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['renter', 'owner', 'admin']);
            $table->timestamps();

            $table->unique(['user_id', 'role']);
        });

        Schema::create('owner_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('business_name')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        // Backfill existing users into user_roles
        $users = DB::table('users')->select('id', 'role')->get();
        foreach ($users as $user) {
            DB::table('user_roles')->insertOrIgnore([
                'user_id' => $user->id,
                'role' => $user->role,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Approved owners also retain renter role
            if ($user->role === 'owner') {
                DB::table('user_roles')->insertOrIgnore([
                    'user_id' => $user->id,
                    'role' => 'renter',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('owner_applications');
        Schema::dropIfExists('user_roles');
    }
};
