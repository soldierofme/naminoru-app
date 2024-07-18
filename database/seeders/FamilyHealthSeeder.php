<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FamilyMember;
use App\Models\FamilyHealthData;

class FamilyHealthSeeder extends Seeder
{
    public function run()
    {
        FamilyMember::factory()
            ->count(4)
            ->has(FamilyHealthData::factory()->count(90))
            ->create();
    }
}