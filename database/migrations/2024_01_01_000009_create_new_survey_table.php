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
        Schema::create('new_survey', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barangay_info_id')->constrained('barangay_info')->onDelete('cascade');
            $table->foreignId('owner_info_id')->constrained('owner_info')->onDelete('cascade');
            $table->foreignId('household_info_id')->constrained('household_info')->onDelete('cascade');
            $table->unsignedBigInteger('animal_info_id')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_survey');
    }
};
