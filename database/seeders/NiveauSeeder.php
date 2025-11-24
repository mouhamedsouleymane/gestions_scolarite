<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Niveau;

class NiveauSeeder extends Seeder
{
    public function run()
    {
        $niveaux = [
            'Licence 1',
            'Licence 2', 
            'Licence 3',
            'Master 1',
            'Master 2'
        ];

        foreach ($niveaux as $niveau) {
            Niveau::firstOrCreate(['nom' => $niveau]);
        }
    }
}