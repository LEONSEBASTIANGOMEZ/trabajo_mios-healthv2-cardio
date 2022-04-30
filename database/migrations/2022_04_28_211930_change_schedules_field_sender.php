<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeSchedulesFieldSender extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('schedules', function (Blueprint $table) {
            $table->dropForeign('schedules_sender_foreign');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->dropIndex('schedules_sender_foreign');
        });

        Schema::table('schedules', function (Blueprint $table) {
            $table->foreign('sender')->references('id')->on('referring_doctors');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
