<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAgreementTypeDoctorScheduleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agreement_type_doctor_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId("agreement_type")->constrained("resources")->comment("Id de recurso del tipo de convenio.");
            $table->foreignId("doctor_schedule_id")->constrained("doctor_schedules")->comment("Id de la programación del doctor");
            $table->timestamps();
        });

        // create table `agreement_type_doctor_schedule` (`id` bigint unsigned not null auto_increment primary key, `agreement_type` bigint unsigned not null, `doctor_schedule_id` bigint unsigned not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
        // alter table `agreement_type_doctor_schedule` add constraint `agreement_type_doctor_schedule_agreement_type_foreign` foreign key (`agreement_type`) references `resources` (`id`)
        // alter table `agreement_type_doctor_schedule` add constraint `agreement_type_doctor_schedule_doctor_schedule_id_foreign` foreign key (`doctor_schedule_id`) references `doctor_schedules` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('agreement_type_doctor_schedule');
    }
}
