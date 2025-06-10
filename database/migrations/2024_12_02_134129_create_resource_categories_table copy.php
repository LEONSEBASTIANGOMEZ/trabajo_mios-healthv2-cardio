<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResourceCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resource_categories', function (Blueprint $table) {
            $table->id();
            $table->string("name")->comment("Nombre de la categoría del recurso");
            $table->string("description")->comment("Descripción de la categoría");
            $table->timestamps();
            $table->softDeletes();
        });

        // create table `resource_categories` (`id` bigint unsigned not null auto_increment primary key, `name` varchar(255) not null comment 'Nombre de la categoría del recurso', `description` varchar(255) not null comment 'Descripción de la categoría', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resource_categories');
    }
}
