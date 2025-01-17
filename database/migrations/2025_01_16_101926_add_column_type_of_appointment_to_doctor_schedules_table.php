<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnTypeOfAppointmentToDoctorSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->bigInteger("type_of_appointment", false, true)->default(0)->comment("Modalidad de a cita (presencial, telefónico, web).");
        });

        // alter table `doctor_schedules` add `type_of_appointment` bigint unsigned not null default '0' comment 'Modalidad de a cita (presencial, telefónico, web).'
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('doctor_schedules', function (Blueprint $table) {
            $table->dropColumn("type_of_appointment");
        });
    }
}
