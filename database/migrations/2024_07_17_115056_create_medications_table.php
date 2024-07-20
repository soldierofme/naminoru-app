<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('family_member_medication', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('family_member_id');
            $table->unsignedBigInteger('medication_id');
            $table->timestamps();

            $table->foreign('family_member_id')
                  ->references('id')
                  ->on('family_members')
                  ->onDelete('cascade');

            $table->foreign('medication_id')
                  ->references('id')
                  ->on('medications')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('family_member_medication');
        Schema::dropIfExists('medications');
    }
};