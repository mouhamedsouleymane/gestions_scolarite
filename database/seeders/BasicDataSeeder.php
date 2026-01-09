<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BasicDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AnneeAcademiqueSeeder::class,
            FiliereSeeder::class,
            NiveauSeeder::class,
            SemestreSeeder::class,
            MatiereSeeder::class,
            EnseignantSeeder::class,
            InscriptionSeeder::class,
            PaiementSeeder::class,
            StageSeeder::class,
        ]);
    }
}
