<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddHourEndAndSpecialityIdToPendingSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pending_schedules', function (Blueprint $table) {
            $table->foreignId('speciality_id')->contrained('speciality_services')->onDelete('cascade')->nullable()->after('doctor_id')->comment('Id de especialidad médica relacionada');
            $table->time('hour_end')->nullable()->after('hour_start')->comment('Hora de la agenada final');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('pending_schedules', function (Blueprint $table) {
            //
        });
    }
}
