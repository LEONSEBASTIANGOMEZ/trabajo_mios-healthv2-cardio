<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePendingCancellationsTable extends Migration
{
    public function up()
    {
        Schema::create('pending_cancellations', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_code')->unique();
            $table->tinyInteger('state')->default(0); // 0 = no cancelada, 1 = cancelada
            $table->json('data')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pending_cancellations');
    }
}

