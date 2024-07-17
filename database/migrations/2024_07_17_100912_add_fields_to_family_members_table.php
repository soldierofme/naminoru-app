<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->float('temperature')->nullable();
            $table->date('next_hospital_visit')->nullable();
            $table->string('weight_height_bmi')->nullable();
            $table->string('current_medication')->nullable();
            $table->string('past_medication')->nullable();
            $table->string('current_condition')->nullable();
            $table->string('uploaded_files')->nullable();
            $table->string('preventive_care_record')->nullable();
            $table->string('icon')->nullable()->after('name');
        });
    }

    public function down()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn([
                'temperature',
                'next_hospital_visit',
                'weight_height_bmi',
                'current_medication',
                'past_medication',
                'current_condition',
                'uploaded_files',
                'preventive_care_record',
                'icon'
            ]);
        });
    }
};