<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDummyFamilyHealthDataTable extends Migration
{
    public function up()
    {
        Schema::create('dummy_family_health_data', function (Blueprint $table) {
            $table->id();
            $table->string('family_member');
            $table->date('date');
            $table->integer('steps');
            $table->float('weight');
            $table->float('height');  // 身長を追加（単位はcmを想定）
            $table->float('bmi');     // BMIを追加
            $table->integer('sleep_hours');
            $table->integer('heart_rate');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('dummy_family_health_data');
    }
}