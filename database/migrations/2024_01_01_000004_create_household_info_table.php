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
        Schema::create('household_info', function (Blueprint $table) {
            $table->id();
            $table->string('household_number')->nullable();
            $table->string('household_type');
            $table->string('purok');
            $table->date('survey_date');
            $table->string('owner_signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('household_info');
    }
};
