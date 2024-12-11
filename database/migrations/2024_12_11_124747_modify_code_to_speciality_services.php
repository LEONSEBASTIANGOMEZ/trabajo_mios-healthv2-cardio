<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyCodeToSpecialityServices extends Migration
{
    public function up()
    {
        Schema::table('speciality_services', function (Blueprint $table) {

            $table->dropForeign(['template_id']);  
            $table->dropColumn('template_id');
            $table->string('code');
        });
    }

    public function down()
    {
        Schema::table('speciality_services', function (Blueprint $table) {
            
            $table->foreignId('template_id')->constrained('templates')->nullable();
            $table->dropColumn('code');
        });
    }
}
