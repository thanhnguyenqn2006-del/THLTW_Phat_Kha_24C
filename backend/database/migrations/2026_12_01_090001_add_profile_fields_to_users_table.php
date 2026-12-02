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
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('address', 500)->nullable()->after('phone');
            $table->string('avatar')->nullable()->after('address');
            $table->enum('role', ['member', 'admin'])->default('member')->after('password');
            $table->boolean('is_active')->default(true)->after('role');

            $table->index(['role', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role', 'is_active']);
            $table->dropColumn(['phone', 'address', 'avatar', 'role', 'is_active']);
        });
    }
};
