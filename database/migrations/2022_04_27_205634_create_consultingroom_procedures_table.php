<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateConsultingroomProceduresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('consultingroom_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultingRoom_id')->constrained('consulting_rooms');
            $table->foreignId('procedure_id')->constrained('procedures');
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
        Schema::dropIfExists('consultingroom_procedures');
    }
}
