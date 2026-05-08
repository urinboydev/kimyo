<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            LanguageSeeder::class,
            RolesAndPermissionsSeeder::class,
            LessonSeeder::class,
            LessonLabItemSeeder::class,
            ElementSeeder::class,
            FormulaSeeder::class,
            QuizSeeder::class,
            ChemistryTopicsQuizSeeder::class,
            ChemistryTopicsTheorySeeder::class,
            GeographyPoliticalMapSeeder::class,
            GeographyContinentsSeeder::class,
            GeographyCapitalsSeeder::class,
            GeographyClimateWeatherSeeder::class,
            GeographyRocksSeeder::class,
            GeographyMineralsSeeder::class,
            GeographyReliefSeeder::class,
            GeographyPhenomenaSeeder::class,
            AppSettingSeeder::class,
            ChemicalReactionSeeder::class,
            NeighborCountrySeeder::class,
            InterestingTasksPdfContentSeeder::class,
            LessonProjectsSeeder::class,
            DocumentSeeder::class,
        ]);

        User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@kimyo.uz',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
    }
}
