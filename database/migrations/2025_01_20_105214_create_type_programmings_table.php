<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTypeProgrammingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('type_programmings', function (Blueprint $table) {
            $table->id();
            $table->string("code")->comment("Código de programación.");
            $table->string("name")->comment("Nombre de la programación.");
            $table->string("duration")->comment("Duración en formato HH:mm");
            $table->timestamps();
        });

        // create table `type_programmings` (`id` bigint unsigned not null auto_increment primary key, `code` varchar(255) not null comment 'Código de programación.', `name` varchar(255) not null comment 'Nombre de la programación.', `duration` varchar(255) not null comment 'Duración en formato HH:mm', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('type_programmings');
    }
}
