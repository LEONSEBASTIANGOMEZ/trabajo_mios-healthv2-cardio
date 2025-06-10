<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeModeDoctorScheduleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('type_mode_doctor_schedule', function (Blueprint $table) {
            $table->id();
            $table->foreignId("type_mode")->constrained("resources")->comment("Id del recurso para tipo de modalidad.");
            $table->foreignId("doctor_schedule_id")->constrained("doctor_schedules")->comment("Id de la programación del doctor.");
            $table->timestamps();
        });
        // create table `type_mode_doctor_schedule` (`id` bigint unsigned not null auto_increment primary key, `type_mode` bigint unsigned not null, `doctor_schedule_id` bigint unsigned not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
        // alter table `type_mode_doctor_schedule` add constraint `type_mode_doctor_schedule_type_mode_foreign` foreign key (`type_mode`) references `resources` (`id`)
        // alter table `type_mode_doctor_schedule` add constraint `type_mode_doctor_schedule_doctor_schedule_id_foreign` foreign key (`doctor_schedule_id`) references `doctor_schedules` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('type_mode_doctor_schedule');
    }
}
