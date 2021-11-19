<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            //$table->string('campaign_code');
            $table->foreignId('campaign_id')->constrained('campaigns')->nullable();
            $table->string('completed_name')->nullable();
            $table->bigInteger('document_type_id');
            $table->string('identification')->nullable();
            $table->bigInteger('city_id')->nullable();
            $table->foreignId('clasification_id')->constrained('general_parameters')->nullable();
            $table->string('last_management')->nullable();
            $table->dateTime('clasification_date')->nullable();
            $table->dateTime('last_management_date')->nullable();
            //$table->dateTime('admission_date')->nullable();
            $table->string('num_valid_transactions')->nullable();
            $table->string('num_busy')->default('0');
            $table->string('num_not_answer')->default('0');
            $table->string('num_managements')->default('0');
            $table->string('procesal_state_detail')->nullable();
            //$table->dateTime('campaign_date')->nullable();
            //$table->string('entity_campaign')->nullable();
            //$table->string('company_work')->nullable();
            //$table->string('previous_campaign')->nullable();
            //$table->string('previous_clasification')->nullable();
            $table->string('management_state')->nullable();
            $table->dateTime('next_management_date')->nullable();
            $table->string('priority')->nullable();
            $table->integer('grace_days')->default(0);
            //$table->string('campaign_state')->nullable();
            //$table->boolean('is_active')->default(1);
            $table->json('other_information')->nullable();
            $table->foreignId('court_costs_type_id')->constrained('general_parameters')->nullable();
            $table->double('court_costs_type_id')->default(0);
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
        Schema::dropIfExists('clients');
    }
}
