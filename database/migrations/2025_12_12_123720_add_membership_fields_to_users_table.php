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
            $table->string('username')->nullable()->unique();
            $table->enum('role', ['admin', 'member'])->default('member')->index();
            $table->enum('status', ['active', 'suspended'])->default('active')->index();
            $table->text('bio')->nullable();
            $table->string('avatar_url')->nullable();
            $table->timestamp('suspended_at')->nullable();
            $table->timestamp('last_login_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'role',
                'status',
                'bio',
                'avatar_url',
                'suspended_at',
                'last_login_at',
            ]);
        });
    }
};
