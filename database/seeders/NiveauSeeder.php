<?php

namespace Database\Seeders;

use App\Models\Niveau;
use Illuminate\Database\Seeder;

class NiveauSeeder extends Seeder
{
    public function run(): void
    {
        $niveaux = [
            ['nom' => 'Licence 1'],
            ['nom' => 'Licence 2'],
            ['nom' => 'Licence 3'],
            ['nom' => 'Master 1'],
            ['nom' => 'Master 2'],
        ];

        foreach ($niveaux as $niveau) {
            Niveau::create($niveau);
        }
    }
}
