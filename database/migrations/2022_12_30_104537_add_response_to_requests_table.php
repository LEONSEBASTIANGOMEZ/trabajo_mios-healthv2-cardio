<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddResponseToRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->enum('schelude_reposition', ['Si', 'No','NA'])->after('observation')->nullable();
            $table->unsignedBigInteger('assigned_doctor')->after('schelude_reposition')->nullable();
            $table->foreign('assigned_doctor')->references('id')->on('doctors');

            $table->json('request_response')->after('assigned_doctor')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('requests', function (Blueprint $table) {
            //
        });
    }
}
