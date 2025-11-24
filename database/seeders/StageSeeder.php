<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stage;
use App\Models\Inscription;
use App\Models\Enseignant;
use App\Models\AnneeAcademique;
use Faker\Factory as Faker;

class StageSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');

        $inscriptions = Inscription::all();
        $enseignants = Enseignant::all();
        $anneesAcademiques = AnneeAcademique::all();

        $institutions = [
            'Société Générale', 'Orange Côte d\'Ivoire', 'Canal+', 'Nestlé', 'Unilever', 'Microsoft', 'Google', 'Facebook', 'Amazon', 'Apple',
            'BNP Paribas', 'Total', 'Shell', 'ExxonMobil', 'Chevron', 'BP', 'Eni', 'Repsol', 'Petrobras', 'Gazprom'
        ];

        foreach ($inscriptions as $inscription) {
            // Check if stage already exists for this inscription
            if (!Stage::where('inscription_id', $inscription->id)->exists()) {
                Stage::create([
                    'inscription_id' => $inscription->id,
                    'institution_accueil' => $institutions[array_rand($institutions)],
                    'enseignant_id' => $enseignants->random()->id,
                    'annee_academique_id' => $anneesAcademiques->random()->id,
                    'date_debut' => $faker->dateTimeBetween('2025-01-01', '2025-06-01')->format('Y-m-d'),
                    'date_fin' => $faker->dateTimeBetween('2025-06-01', '2025-12-31')->format('Y-m-d'),
                ]);
            }
        }
    }
}
