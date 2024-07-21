<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->string('last_name')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name_kana')->nullable();
            $table->string('first_name_kana')->nullable();
            $table->string('gender')->nullable();
            $table->string('blood_type')->nullable();
            $table->string('rh_factor')->nullable();
            $table->float('height')->nullable();  // 身長カラム
            $table->float('weight')->nullable();  // 体重カラム
        });
    }

    public function down()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn([
                'last_name', 'first_name', 'last_name_kana', 'first_name_kana',
                'gender', 'blood_type', 'rh_factor', 'height', 'weight'
            ]);
        });
    }
};
