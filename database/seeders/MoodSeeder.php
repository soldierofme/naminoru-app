<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /* DB::table('moods')->truncate(); */

        $date = Carbon::now();

        for ($i = 1; $i < 15; $i++) {
            DB::table('moods')->insert([
                'id' => $i,
                'mood_code' => rand(1, 5),
                'created_at' => $date->copy()->subDays(15 - $i),
                'updated_at' => $date->copy()->subDays(15 - $i),
            ]);

        }
    }
}
