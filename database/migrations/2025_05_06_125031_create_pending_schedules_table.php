<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendingSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pending_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade')->comment('Id del doctor relacionado a la agenda');
            $table->foreignId('speciality_id')->contrained('speciality_services')->onDelete('cascade')->nullable()->comment('Id de especialidad médica relacionada');
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms')->onDelete('cascade')->comment('Id de consultorio donde se programó la agenda');
            $table->foreignId('type_programming_id')->constrained('type_programmings')->onDelete('cascade')->comment('Id del típo de programación');
            $table->date('date')->comment('Fecha programada para la agenda');
            $table->time('hour_start')->comment('Hora de la agenda inicial');
            $table->time('hour_end')->nullable()->comment('Hora de la agenada final');
            $table->integer('day')->nullable()->comment('Día de la semana de la agenda');
            $table->string('state')->nullable()->comment('Estado de la agenda, (gestionado - pendiente)');
            $table->json('extra')->nullable()->comment('Información de la agenda completa desde Servinte');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('pending_schedules');
    }
}
