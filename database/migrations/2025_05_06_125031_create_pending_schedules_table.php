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
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms')->onDelete('cascade')->comment('Id de consultorio donde se programó la agenda');
            $table->string('date')->comment('Fecha programada para la agenda');
            $table->time('hour_start')->comment('Hora de la agenda inicial');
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
