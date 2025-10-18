<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('animal_info', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('new_survey_id');
            $table->string('name')->nullable();
            $table->string('type');
            $table->string('breed')->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('age', 50)->nullable();
            $table->integer('quantity');
            $table->string('vaccination_status')->nullable();
            $table->string('birthdate')->nullable(); // Stores YYYY-MM
            $table->date('vaccination_date')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('animal_info');
    }
};
