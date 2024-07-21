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
            $table->unsignedBigInteger('family_member_id')->after('id')->nullable();
            $table->date('mood_date')->after('mood_code')->nullable();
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
            $table->dropForeign('moods_family_member_id_foreign');
        });

        Schema::table('moods', function (Blueprint $table) {
            $table->dropColumn([
                'family_member_id',
                'mood_date'
            ]);
        });
    }
};
