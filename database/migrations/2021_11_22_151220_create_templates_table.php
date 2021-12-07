<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->string('name',140);
            $table->json('data')->nullable();
            /*$table->foreignId('type')->constrained('configuration_values');
            $table->string('key',120);
            $table->foreignId('control_type')->constrained('configuration_values');
            $table->string('label',120);
            $table->string('value',120);
            $table->boolean('required');
            $table->boolean('can_add');
            $table->string('options',550);
            $table->integer('min_length');
            $table->integer('max_length');
            $table->boolean('in_report');
            $table->string('preload',120);
            $table->boolean('is_father');
            $table->string('dependencies',5000);
            $table->boolean('disabled');
            $table->integer('cols');
            $table->string('edit_roles',550);
            $table->string('see_roles',550);*/
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('templates');
    }
}
