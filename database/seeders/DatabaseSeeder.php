<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            FamilyMemberSeeder::class,
            MoodSeeder::class,
            DummyFamilyHealthDataSeeder::class,
        ]);
    }
}
