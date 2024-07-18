<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFamilyHealthDataTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('family_health_data')) {
            Schema::create('family_health_data', function (Blueprint $table) {
                $table->id();
                $table->foreignId('family_member_id')->constrained();
                $table->float('weight')->nullable();
                $table->integer('systolic_pressure')->nullable();
                $table->integer('diastolic_pressure')->nullable();
                $table->integer('steps')->nullable();
                $table->float('sleep_duration')->nullable();
                $table->date('menstrual_cycle_start')->nullable();
                $table->date('date');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('family_health_data');
    }
}