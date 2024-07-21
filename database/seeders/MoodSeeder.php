<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use App\Models\Mood;
use App\Models\FamilyMember;

class MoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $date = Carbon::now();

        $hiro = FamilyMember::where('name', '金子 裕昌')->first();
        $taro = FamilyMember::where('name', '山田 太郎')->first();
        $hanako = FamilyMember::where('name', '山田 花子')->first();

        for ($i = 1; $i < 15; $i++) {
            Mood::create([
        'family_member_id' => $hiro->id,
        'mood_code' => rand(1, 5),
        'mood_date' => $date->copy()->subDays(15 - $i),
        'created_at' => $date->copy()->subDays(15 - $i),
        'updated_at' => $date->copy()->subDays(15 - $i),
            ]);
        }

        for ($i = 1; $i < 15; $i++) {
            Mood::create([
        'family_member_id' => $taro->id,
        'mood_code' => rand(1, 5),
        'mood_date' => $date->copy()->subDays(15 - $i),
        'created_at' => $date->copy()->subDays(15 - $i),
        'updated_at' => $date->copy()->subDays(15 - $i),
            ]);
        }
        for ($i = 1; $i < 15; $i++) {
            Mood::create([
        'family_member_id' => $hanako->id,
        'mood_code' => rand(1, 5),
        'mood_date' => $date->copy()->subDays(15 - $i),
        'created_at' => $date->copy()->subDays(15 - $i),
        'updated_at' => $date->copy()->subDays(15 - $i),
            ]);
        }
    }
}
