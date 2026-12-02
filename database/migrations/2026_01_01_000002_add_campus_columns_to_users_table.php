<?php

use App\Enums\UserRole;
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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('faculty_id')
                ->nullable()
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('role')->default(UserRole::Mahasiswa->value)->after('password');
            $table->boolean('is_verified_member')->default(false)->after('role');
            $table->boolean('active')->default(true)->after('is_verified_member');
            $table->unsignedInteger('points')->default(0)->after('active');
            $table->string('avatar_path')->nullable()->after('points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('faculty_id');
            $table->dropColumn([
                'phone',
                'role',
                'is_verified_member',
                'active',
                'points',
                'avatar_path',
            ]);
        });
    }
};
