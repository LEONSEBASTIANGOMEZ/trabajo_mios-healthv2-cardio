<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCupsConceptoFacturacionToProceduresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('procedures', function (Blueprint $table) {
            $table->string('cups')->default('00')->comment('Homologación de Clasificación Única de Procedimientos de Salud');
            $table->string('concepto_facturacion')->default('00')->comment('Homologación de conceptos de facturación');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('procedures', function (Blueprint $table) {
            $table->dropColumn(['cups', 'concepto_facturacion']); 
        });
    }
}
