<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AnneeAcademique;

class AnneeAcademiqueSeeder extends Seeder
{
    public function run()
    {
        AnneeAcademique::firstOrCreate(['annee' => '2023-2024'], ['est_actuelle' => false]);
        AnneeAcademique::firstOrCreate(['annee' => '2024-2025'], ['est_actuelle' => true]);
        AnneeAcademique::firstOrCreate(['annee' => '2025-2026'], ['est_actuelle' => false]);
    }
}