<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnIsExtraScheduleToTemporalSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('temporal_schedules', function (Blueprint $table) {
            $table->boolean("is_extra_schedule")->default(0)->comment("Flag que indica que es ua agenda extra.");
        });

        // alter table `temporal_schedules` add `is_extra_schedule` tinyint(1) not null default '0' comment 'Flag que indica que es ua agenda extra.'
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('temporal_schedules', function (Blueprint $table) {
            $table->dropColumn("is_extra_schedule");
        });
    }
}
