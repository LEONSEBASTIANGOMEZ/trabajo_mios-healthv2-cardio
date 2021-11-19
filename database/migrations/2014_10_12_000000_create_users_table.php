<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
    * Run the migrations.
    *
    * @author:  Yanelis Sardoth Blanchar
    * Fecha creación:  2021/05/11    
    * @return void
    */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('array_entidad')->nullable();
            $table->string('rol')->nullable();
            $table->string('grupo_id')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     * @author:  Yanelis Sardoth Blanchar
     * Fecha creación:  2021/05/11    
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
