<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('moods', function (Blueprint $table) {
            $table->unsignedBigInteger('family_member_id')->after('id')->nullable()->change();
            $table->date('mood_date')->nullable()->change()->after('mood_code');
        });

        Schema::table('moods', function (Blueprint $table) {
            $table->foreign('family_member_id')
                  ->references('id')->on('family_members')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('moods', function (Blueprint $table) {
            $table->dropColumn('family_member_id');
            $table->dropColumn('mood_date');
        });
    }
};
