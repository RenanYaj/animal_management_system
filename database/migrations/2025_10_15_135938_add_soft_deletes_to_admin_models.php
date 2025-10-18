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
        // Add soft deletes to services table
        Schema::table('services', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to categories table
        Schema::table('categories', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to suppliers table
        Schema::table('suppliers', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to supplies table
        Schema::table('supplies', function (Blueprint $table) {
            $table->softDeletes();
        });

        // Add soft deletes to users table
        Schema::table('users', function (Blueprint $table) {
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove soft deletes from services table
        Schema::table('services', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from categories table
        Schema::table('categories', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from suppliers table
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from supplies table
        Schema::table('supplies', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        // Remove soft deletes from users table
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};
