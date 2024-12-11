<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDoctorCamposToDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            
            $table->string('code',120)->unique();
            $table->string('full_name',120);


            $table->dropColumn('first_name');
            $table->dropColumn('last_name');
            $table->dropColumn('email');
            $table->dropColumn('identification');
            $table->dropColumn('password');
            $table->dropColumn('preference');
            $table->dropColumn('remitter');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('identification');
            $table->string('password');
            $table->string('preference');
            $table->string('remitter');

            $table->dropColumn('code');
            $table->dropColumn('full_name');

        });
    }
}
