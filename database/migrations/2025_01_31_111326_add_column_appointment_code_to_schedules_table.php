<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnAppointmentCodeToSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('appointment_code')->nullable()->after('id')
            ->comment('Código de la cita en el sistema de Servinte');
        });

        // alter table `schedules` add `appointment_code` varchar(255) null after `id` comment 'Código de la cita en el sistema de Servinte';
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('appointment_code');
        });
    }
}
