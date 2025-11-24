<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Filiere;

class FiliereSeeder extends Seeder
{
    public function run()
    {
        $filieres = [
            'Informatique',
            'Gestion',
            'Comptabilité',
            'Marketing',
            'Ressources Humaines'
        ];

        foreach ($filieres as $filiere) {
            Filiere::firstOrCreate(['nom' => $filiere]);
        }
    }
}