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
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('username', 80)->unique();
            $table->string('password');
            $table->string('full_name', 150);
            $table->string('email', 150)->nullable()->unique();
            $table->string('role', 30)->default('admin');
            $table->tinyInteger('status')->default(1);
            $table->timestamp('last_login')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['role', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
