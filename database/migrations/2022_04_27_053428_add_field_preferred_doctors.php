<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldPreferredDoctors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('preferred_doctors', function (Blueprint $table) {
            $table->foreignId('specialityService_id')->constrained('speciality_services');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('preferred_doctors', function (Blueprint $table) {
            $table->dropColumn('specialityService_id');
        });
    }
}
