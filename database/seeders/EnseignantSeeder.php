<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Enseignant;
use App\Models\Matiere;
use Faker\Factory as Faker;

class EnseignantSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('fr_FR');
        
        $matieres = Matiere::with(['filiere', 'niveau', 'semestre'])->get();
        
        foreach ($matieres as $matiere) {
            Enseignant::firstOrCreate(
                [
                    'matiere_id' => $matiere->id,
                    'semestre_id' => $matiere->semestre_id,
                    'niveau_id' => $matiere->niveau_id
                ],
                [
                    'nom' => strtoupper($faker->lastName),
                    'prenom' => $faker->firstName,
                    'email' => $faker->unique()->email,
                    'telephone' => $faker->phoneNumber,
                    'specialite' => $matiere->nom
                ]
            );
        }
    }
}