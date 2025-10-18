<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('barangay_info', function (Blueprint $table) {
            $table->id();
            $table->string('barangay_name');
            $table->string('zipcode');
            $table->string('city');
            $table->string('province');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('barangay_info');
    }
};
