<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->string('fechasolicitaasignarcita')->comment('Fecha en la que el usuario solicita le sea asignada la cita')->nullable()->after('appointment_code');
            $table->string('fechaofrecimientocita')->comment('Fecha de la cita mas proxima que se le ofreció al paciente.')->nullable()->after('fechasolicitaasignarcita');
            $table->string('fechasolicitudcita')->comment('Fecha solicitud de la cita')->nullable()->after('fechaofrecimientocita');
        });

        // alter table `schedules` add `fechasolicitaasignarcita` varchar(255) null comment 'Fecha en la que el usuario solicita le sea asignada la cita' after `appointment_code`, add `fechaofrecimientocita` varchar(255) null comment 'Fecha de la cita mas proxima que se le ofreció al paciente.' after `fechasolicitaasignarcita`, add `fechasolicitudcita` varchar(255) null comment 'Fecha solicitud de la cita' after `fechaofrecimientocita`
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropColumn('fechasolicitaasignarcita');
            $table->dropColumn('fechaofrecimientocita');
            $table->dropColumn('fechasolicitudcita');
        });
    }
}
