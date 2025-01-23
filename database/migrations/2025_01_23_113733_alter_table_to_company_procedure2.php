<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterTableToCompanyProcedure2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('company_procedure', function (Blueprint $table) {
            $table->enum('state_procedure', ['CONTRATO INSTITUCIONAL', 'NO CONTRATADO'])->after('type_company');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('company_procedure', function (Blueprint $table) {
            //
        });
    }
}
