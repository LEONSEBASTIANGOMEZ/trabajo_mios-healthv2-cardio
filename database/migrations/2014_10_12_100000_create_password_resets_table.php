<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePasswordResetsTable extends Migration
{
    /**
     * Run the migrations.
     * @author:  Yanelis Sardoth Blanchar
     * Fecha creación:  2021/05/11    
     * @return void
     */
    public function up()
    {
        Schema::create('password_resets', function (Blueprint $table) {
            $table->string('email')->index();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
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
        Schema::dropIfExists('password_resets');
    }
}
