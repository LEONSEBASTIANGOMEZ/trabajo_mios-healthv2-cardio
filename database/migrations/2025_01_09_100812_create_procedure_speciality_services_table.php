<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProcedureSpecialityServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('procedure_speciality_services', function (Blueprint $table) {    
            $table->id();
            $table->unsignedBigInteger( 'procedure_id');
            $table->unsignedBigInteger('speciality_service_id');
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['procedure_id', 'speciality_service_id'], 'unique_procedure_speciality_services');

            $table->foreign('procedure_id')->references('id')->on('procedures')->onDelete('restrict');
            $table->foreign('speciality_service_id')->references('id')->on('speciality_services')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('procedure_speciality_services');
    }
}
