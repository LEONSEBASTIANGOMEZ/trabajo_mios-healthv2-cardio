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
            $table->timestamp('start')->nullable();
            $table->timestamp('end')->nullable();
            $table->foreignId('state')->constrained('parameters')->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients')->default('NULL');
            $table->foreignId('procedure_id')->nullable()->constrained('procedures')->default('NULL');
            $table->foreignId('speciality_id')->constrained('speciality_services')->nullable();
            $table->foreignId('consulting_room_id')->constrained('consulting_rooms')->nullable();
            $table->timestamp('date_client')->nullable();
            $table->timestamp('first_date')->nullable();
            $table->foreignId('sender')->nullable()->constrained('doctors');
            $table->string('entity')->nullable();
            $table->foreignId('campaign_id')->nullable()->constrained('campaigns')->default('NULL');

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
