<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToScheduleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->unsignedBigInteger('mode_id')->nullable();
            $table->unsignedBigInteger('meeting_type_id')->nullable();
            $table->unsignedBigInteger('procedure_type_id')->nullable();
            $table->unsignedBigInteger('programming_type_id')->nullable();
            $table->unsignedBigInteger('meeting_sub_type_id')->nullable();
            $table->unsignedBigInteger('rrhh_id')->nullable();
            $table->text('observations')->nullable();
            $table->json('other_information')->nullable();
            //Relaciones
            $table->foreign('mode_id')->references('id')->on('resources');
            $table->foreign('meeting_type_id')->references('id')->on('resources');
            $table->foreign('procedure_type_id')->references('id')->on('resources');
            $table->foreign('programming_type_id')->references('id')->on('resources');
            $table->foreign('meeting_sub_type_id')->references('id')->on('resources');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('schedule', function (Blueprint $table) {
            //
        });
    }
}
