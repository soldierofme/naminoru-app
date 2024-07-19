<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DummyFamilyHealthData;
use Carbon\Carbon;

class DummyFamilyHealthDataSeeder extends Seeder
{
    public function run()
    {
        $familyMembers = [
            'Mom' => ['height' => 160, 'weight_range' => [50, 65]],
            'Dad' => ['height' => 175, 'weight_range' => [65, 80]],
            'Sister' => ['height' => 155, 'weight_range' => [45, 60]],
            'Brother' => ['height' => 170, 'weight_range' => [60, 75]]
        ];
        
        $startDate = Carbon::now()->subDays(30);

        foreach ($familyMembers as $member => $data) {
            for ($i = 0; $i < 30; $i++) {
                $weight = rand($data['weight_range'][0] * 10, $data['weight_range'][1] * 10) / 10;
                $height = $data['height'];
                $bmi = round($weight / (($height / 100) ** 2), 1);

                DummyFamilyHealthData::create([
                    'family_member' => $member,
                    'date' => $startDate->copy()->addDays($i),
                    'steps' => rand(5000, 15000),
                    'weight' => $weight,
                    'height' => $height,
                    'bmi' => $bmi,
                    'sleep_hours' => rand(5, 10),
                    'heart_rate' => rand(60, 100),
                ]);
            }
        }
    }
}