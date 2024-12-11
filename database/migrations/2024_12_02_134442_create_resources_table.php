<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResourcesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId("resource_category_id")
            ->constrained("resource_categories")
            ->comment("Id de la categoría");
            $table->string("code")->comment("Código del recurso.");
            $table->string("name")->comment("Nombre del recurso.");
            $table->timestamps();
            $table->softDeletes();
        });

        // create table `resources` (`id` bigint unsigned not null auto_increment primary key, `resource_category_id` bigint unsigned not null, `code` varchar(255) not null comment 'Código del recurso.', `name` varchar(255) not null comment 'Nombre del recurso.', `created_at` timestamp null, `updated_at` timestamp null) default character set utf8mb4 collate 'utf8mb4_unicode_ci'
        // alter table `resources` add constraint `resources_resource_category_id_foreign` foreign key (`resource_category_id`) references `resource_categories` (`id`)
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('resources');
    }
}
