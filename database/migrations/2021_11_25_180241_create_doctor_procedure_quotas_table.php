<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorProcedureQuotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctor_procedure_quotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->contrained('doctors');
            $table->foreignId('procedure_id')->constrained('procedures');
            $table->integer('quotas');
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
        Schema::dropIfExists('doctor_procedure_quotas');
    }
}
