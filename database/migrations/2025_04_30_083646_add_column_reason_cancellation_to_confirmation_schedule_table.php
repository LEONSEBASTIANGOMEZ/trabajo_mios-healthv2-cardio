<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnReasonCancellationToConfirmationScheduleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('confirmation_schedule', function (Blueprint $table) {
            $table->string('reason_cancellation', 500)->nullable()->after('indicator_confirmation')->comment('Motivo de la cancelación proporcionado por el paciente');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('confirmation_schedule', function (Blueprint $table) {
            $table->dropColumn('reason_cancellation');
        });
    }
}
