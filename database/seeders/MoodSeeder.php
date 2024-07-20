<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // erase all
        DB::table('moods')->truncate();

        $date = Carbon::now();

        for ($i = 1; $i < 15; $i++) {
            DB::table('moods')->insert([
                'id' => $i,
                'family_member_id' => 1,
                'mood_code' => rand(1, 5),
                'mood_date' => $date->copy()->subDays(15 - $i),
                'created_at' => $date->copy()->subDays(15 - $i),
                'updated_at' => $date->copy()->subDays(15 - $i),
            ]);

        }
    }
}
