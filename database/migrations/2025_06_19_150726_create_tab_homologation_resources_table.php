<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTabHomologationResourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tab_homologation_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_padre')->constrained('resources')->onDelete('cascade')->comment('ID del padre de la tabla resources');
            $table->foreignId('id_hijo')->constrained('resources')->onDelete('cascade')->comment('ID del hijo de la tabla resources');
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
        Schema::dropIfExists('tab_homologation_resources');
    }
}
