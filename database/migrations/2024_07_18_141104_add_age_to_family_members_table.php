<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAgeToFamilyMembersTable extends Migration
{
    public function up()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->integer('age')->nullable();
        });
    }

    public function down()
    {
        Schema::table('family_members', function (Blueprint $table) {
            $table->dropColumn('age');
        });
    }
}