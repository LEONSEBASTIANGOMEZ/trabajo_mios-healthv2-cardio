<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConfirmationScheduleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('confirmation_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->contrained('schedules')->comment('Id de schedules');
            $table->string('appointment_code')->nullable()->comment('Código asociado a la cita medica');
            $table->char('send_indicator')->default(0)->comment('Indicador de si el correo fue enviado (0 = no enviado, 1 = enviado)');
            $table->char('indicator_confirmation')->default(0)->comment('Indicador de si el correo fue confirmado por el usuario (0 = estado en espera 1 = confirmado, 2 =  no confirmado)');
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
        Schema::dropIfExists('confirmation_schedule');
    }
}
