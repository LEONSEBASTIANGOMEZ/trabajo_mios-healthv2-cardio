<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            //$table->bigInteger('user_id');
            $table->foreignId('user_id')->constrained('doctor_users');
            $table->foreignId('speciality_id')->constrained('speciality_services');
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms');
            $table->boolean('preferent')->index();
            $table->json('data');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('doctors');
    }
}
