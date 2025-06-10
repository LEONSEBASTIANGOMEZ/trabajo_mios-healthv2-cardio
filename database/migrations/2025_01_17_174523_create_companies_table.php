<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Campo que registra el nombre de la empresa');
            $table->string('code')->unique()->comment('Campo que registra el codigo unico interno de las empresas');
            $table->boolean('state_agreement')->default(true)->comment('Campo que registra el estado de la empresa ');
            $table->unsignedBigInteger('type_id')->comment('Campo que registra la asociacion con resourses para tipo de empresa.');
            $table->foreign('type_id')->references('id')->on('resources');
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
        Schema::dropIfExists('companies');
    }
}
