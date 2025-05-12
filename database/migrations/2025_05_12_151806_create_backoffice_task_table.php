<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBackofficeTaskTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('backoffice_task', function (Blueprint $table) {
            $table->id();
            $table->string('description')->comment('Descripción detallada de la tarea a realizar en backoffice');
            $table->string('item_code')->comment('Código del ítem relacionado a la tarea');
            $table->string('item_type')->comment('Tipo de item a homologar (procedure, type_programming)');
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
        Schema::dropIfExists('backoffice_task');
    }
}
