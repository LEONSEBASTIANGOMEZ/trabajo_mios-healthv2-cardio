<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcceptedProceduresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accepted_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_procedure_id')->constrained('doctor_procedures')->comment('Id del procedimiento del doctor.');
            $table->foreignId('doctor_schedule_id')->constrained('doctor_schedules')->comment('Id de la agenda del doctor.');
            $table->timestamps();
        });
        // create table `accepted_procedures` (`id` bigint unsigned not null auto_increment primary key, `doctor_procedure_id` bigint unsigned not null, `doctor_schedule_id` bigint unsigned not null, `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
        // alter table `accepted_procedures` add constraint `accepted_procedures_doctor_procedure_id_foreign` foreign key (`doctor_procedure_id`) references `doctor_procedures` (`id`)
        // alter table `accepted_procedures` add constraint `accepted_procedures_doctor_schedule_id_foreign` foreign key (`doctor_schedule_id`) references `doctor_schedules` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('accepted_procedures');
    }
}
