<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProcedureSpecialityServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('procedure_speciality_services', function (Blueprint $table) {
            $table->foreignId("billing_concepts")->constrained("resources")->comment("Concepto de facturación.");
            $table->text("preparation_comments")->comment("Observaciones de preparación para el examen");
            $table->text("observation")->comment("Observaciones para el asesor.");
        });

        // alter table `procedure_speciality_services` add `billing_concepts` bigint unsigned not null, add `preparation_comments` text not null comment 'Observaciones de preparación para el examen', add `observation` text not null comment 'Observaciones para el asesor.'
        // alter table `procedure_speciality_services` add constraint `procedure_speciality_services_billing_concepts_foreign` foreign key (`billing_concepts`) references `resources` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('procedure_speciality_services', function (Blueprint $table) {
            $table->dropColumn("billing_concepts");
            $table->dropColumn("preparation_comments");
            $table->dropColumn("observation");
        });
    }
}
