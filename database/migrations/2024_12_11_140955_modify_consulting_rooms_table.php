<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyConsultingRoomsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('consulting_rooms', function (Blueprint $table) {

            // Eliminar la columna 'address'
            if (Schema::hasColumn('consulting_rooms', 'address')) {
                $table->dropColumn('address');
            }

            $table->string('code')->unique()->after('name');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $table->string('address', 120)->nullable();

        $table->dropColumn('codigo');
    }
}
