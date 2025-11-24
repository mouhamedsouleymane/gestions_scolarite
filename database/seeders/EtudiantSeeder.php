<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inscription;
use Faker\Factory as Faker;

class EtudiantSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');
        
        for ($i = 1; $i <= 99; $i++) {
            $filiereId = (($i - 1) % 5) + 1; // 1-5
            $niveauId = (($i - 1) % 5) + 1;  // 1-5
            
            Inscription::firstOrCreate(
                ['matricule' => sprintf('ETU2024%03d', $i)],
                [
                    'nom' => strtoupper($faker->lastName),
                    'prenom' => $faker->firstName,
                    'date_naissance' => $faker->dateTimeBetween('1995-01-01', '2005-12-31')->format('Y-m-d'),
                    'lieu_naissance' => $faker->city,
                    'filiere_id' => $filiereId,
                    'niveau_id' => $niveauId,
                    'telephone_parent' => $faker->phoneNumber,
                    'handicap' => $faker->boolean(5), // 5% de chance
                    'boursier' => $faker->boolean(30), // 30% de boursiers
                    'annee_academique_id' => 2
                ]
            );
        }
    }
}