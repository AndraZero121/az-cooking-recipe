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
        Schema::table('recipes', function (Blueprint $table) {
            $table->string('cover_image_path')->nullable()->after('is_featured');
            $table->decimal('average_rating', 3, 2)->default(0)->after('cover_image_path');
            $table->unsignedInteger('ratings_count')->default(0)->after('average_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipes', function (Blueprint $table) {
            $table->dropColumn(['cover_image_path', 'average_rating', 'ratings_count']);
        });
    }
};
