<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctor_users', function (Blueprint $table) {
            $table->id();
            $table->string('email',120)->unique();
            $table->string('first_name',120);
            $table->string('last_name',120);
            $table->string('identification',120)->unique();
            $table->string('password',120);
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
        Schema::dropIfExists('doctor_users');
    }
}
