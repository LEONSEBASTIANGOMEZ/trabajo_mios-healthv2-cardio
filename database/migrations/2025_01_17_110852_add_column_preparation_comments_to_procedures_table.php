<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnPreparationCommentsToProceduresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('procedures', function (Blueprint $table) {
            $table->foreignId("procedure_type")->constrained("resources")->comment("Tipo de Procedimiento.");
        });
        //alter table `procedures` add `procedure_type` bigint unsigned not null
        //alter table `procedures` add constraint `procedures_procedure_type_foreign` foreign key (`procedure_type`) references `resources` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('procedures', function (Blueprint $table) {
            $table->dropColumn("procedure_type");
        });
    }
}
