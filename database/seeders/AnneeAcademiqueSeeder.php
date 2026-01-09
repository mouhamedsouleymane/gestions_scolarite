<?php

namespace Database\Seeders;

use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;

class AnneeAcademiqueSeeder extends Seeder
{
    public function run(): void
    {
        AnneeAcademique::create([
            'annee' => '2025-2026',
            'est_actuelle' => true,
        ]);
    }
}
