<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors');
            $table->timestamp('start');
            $table->timestamp('end');
            $table->foreignId('state')->constrained('parameters')->nullable();
            $table->foreignId('client_id')->constrained('clients')->nullable();
            $table->foreignId('procedure_id')->constrained('procedures')->nullable();
            $table->foreignId('speciality_id')->constrained('speciality_services')->nullable();
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms')->nullable();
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
        Schema::dropIfExists('schedules');
    }
}
