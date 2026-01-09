<?php

namespace Database\Seeders;

use App\Models\Semestre;
use Illuminate\Database\Seeder;

class SemestreSeeder extends Seeder
{
    public function run(): void
    {
        $semestres = [
            ['nom' => 'Semestre 1', 'numero' => 1],
            ['nom' => 'Semestre 2', 'numero' => 2],
        ];

        foreach ($semestres as $semestre) {
            Semestre::create($semestre);
        }
    }
}
