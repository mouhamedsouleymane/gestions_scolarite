<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = [
            ['nom' => 'Informatique'],
            ['nom' => 'Gestion'],
            ['nom' => 'Comptabilité'],
            ['nom' => 'Marketing'],
            ['nom' => 'Ressources Humaines'],
            ['nom' => 'Logistique'],
            ['nom' => 'Commerce International'],
        ];

        foreach ($filieres as $filiere) {
            Filiere::create($filiere);
        }
    }
}