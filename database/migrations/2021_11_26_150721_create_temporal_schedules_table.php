<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemporalSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('temporal_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors');
            $table->timestamp('start')->nullable();
            $table->timestamp('end')->nullable();
            $table->foreignId('state')->constrained('parameters')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients')->default('NULL');
            $table->foreignId('procedure_id')->nullable()->constrained('procedures')->default('NULL');
            $table->foreignId('speciality_id')->constrained('speciality_services')->nullable();
            $table->foreignId('campaign_id')->constrained('campaigns');
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms')->nullable();
            $table->foreignId('schedule_id')->nullable()->constrained('schedules')->default('NULL');
            $table->bigInteger('user_delete')->nullable();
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
        Schema::dropIfExists('temporal_schedules');
    }
}
