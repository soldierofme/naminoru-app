<?php

namespace Database\Factories;

use App\Models\HealthData;
use App\Models\FamilyMember;
use Illuminate\Database\Eloquent\Factories\Factory;

class HealthDataFactory extends Factory
{
    protected $model = HealthData::class;

    public function definition()
    {
        return [
            'family_member_id' => FamilyMember::factory(),
            'weight' => $this->faker->randomFloat(1, 40, 100),
            'systolic_pressure' => $this->faker->numberBetween(90, 140),
            'diastolic_pressure' => $this->faker->numberBetween(60, 90),
            'steps' => $this->faker->numberBetween(1000, 20000),
            'date' => $this->faker->dateTimeBetween('-3 months', 'now'),
        ];
    }
}