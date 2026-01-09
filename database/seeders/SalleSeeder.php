<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class SalleSeeder extends Seeder
{
    public function run(): void
    {
        $salles = [
            // Classes
            ['nom' => 'Salle A101', 'type' => 'classe', 'capacite' => 30, 'localisation' => 'Bâtiment A - 1er étage', 'ressources' => json_encode(['Tableau blanc', 'Projecteur', 'Climatisation'])],
            ['nom' => 'Salle A102', 'type' => 'classe', 'capacite' => 30, 'localisation' => 'Bâtiment A - 1er étage', 'ressources' => json_encode(['Tableau blanc', 'Projecteur'])],
            ['nom' => 'Salle A201', 'type' => 'classe', 'capacite' => 35, 'localisation' => 'Bâtiment A - 2ème étage', 'ressources' => json_encode(['Tableau blanc', 'Projecteur', 'Climatisation'])],
            ['nom' => 'Salle B101', 'type' => 'classe', 'capacite' => 25, 'localisation' => 'Bâtiment B - 1er étage', 'ressources' => json_encode(['Tableau blanc', 'Climatisation'])],
            ['nom' => 'Salle B102', 'type' => 'classe', 'capacite' => 28, 'localisation' => 'Bâtiment B - 1er étage', 'ressources' => json_encode(['Tableau blanc', 'Projecteur'])],
            
            // Amphithéâtres
            ['nom' => 'Amphi 1', 'type' => 'amphi', 'capacite' => 100, 'localisation' => 'Bâtiment C - Rez-de-chaussée', 'ressources' => json_encode(['Projecteur', 'Sonorisation', 'Climatisation', 'Écran géant'])],
            ['nom' => 'Amphi 2', 'type' => 'amphi', 'capacite' => 80, 'localisation' => 'Bâtiment C - 1er étage', 'ressources' => json_encode(['Projecteur', 'Sonorisation', 'Climatisation'])],
            
            // Laboratoires
            ['nom' => 'Labo Info 1', 'type' => 'labo', 'capacite' => 20, 'localisation' => 'Bâtiment D - Rez-de-chaussée', 'ressources' => json_encode(['20 PC', 'Projecteur', 'Climatisation', 'Réseau'])],
            ['nom' => 'Labo Info 2', 'type' => 'labo', 'capacite' => 25, 'localisation' => 'Bâtiment D - 1er étage', 'ressources' => json_encode(['25 PC', 'Projecteur', 'Climatisation', 'Réseau'])],
            ['nom' => 'Labo Électronique', 'type' => 'labo', 'capacite' => 15, 'localisation' => 'Bâtiment E - Rez-de-chaussée', 'ressources' => json_encode(['Équipements électroniques', 'Oscilloscopes', 'Multimètres'])],
        ];

        foreach ($salles as $salle) {
            Salle::create($salle);
        }
    }
}
