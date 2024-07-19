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
            $table->float('weight')->nullable();  // 体重カラム
            $table->float('height')->nullable();  // 身長カラム
            $table->float('bmi')->nullable();     // BMIカラム
            $table->date('next_hospital_visit')->nullable();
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
                'weight',       // 体重カラム
                'height',       // 身長カラム
                'bmi',          // BMIカラム
                'next_hospital_visit',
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
