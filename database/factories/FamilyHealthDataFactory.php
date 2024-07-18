<?php

namespace Database\Factories;

use App\Models\FamilyHealthData;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Factories\Factory;

class FamilyHealthDataFactory extends Factory
{
    protected $model = FamilyHealthData::class;

    public function definition()
    {
        return [
            'family_member_id' => FamilyMember::factory(),
            'weight' => $this->faker->randomFloat(1, 40, 100),
            'systolic_pressure' => $this->faker->numberBetween(90, 140),
            'diastolic_pressure' => $this->faker->numberBetween(60, 90),
            'steps' => $this->faker->numberBetween(1000, 20000),
            'sleep_duration' => $this->faker->randomFloat(1, 5, 10),
            'menstrual_cycle_start' => $this->faker->boolean(20) ? $this->faker->dateTimeBetween('-3 months', 'now') : null,
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}