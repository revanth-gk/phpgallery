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
        Schema::table('images', function (Blueprint $table) {
            // Update privacy_level to use enum-like values: 'public', 'private', 'draft'
            $table->string('privacy_level')->default('public')->change();
            
            // Add index for performance when filtering by privacy
            $table->index(['privacy_level', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropIndex(['privacy_level', 'user_id']);
        });
    }
};
