<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Salle;

class SalleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salles = [
            [
                'nom' => 'A101',
                'type' => 'classe',
                'capacite' => 40,
                'localisation' => 'Bâtiment A - 1er étage',
                'ressources' => ['projecteur' => true, 'tableau' => 'blanc'],
                'commentaires' => 'Salle standard pour cours magistraux.',
            ],
            [
                'nom' => 'A102',
                'type' => 'classe',
                'capacite' => 35,
                'localisation' => 'Bâtiment A - 1er étage',
                'ressources' => ['projecteur' => true],
                'commentaires' => null,
            ],
            [
                'nom' => 'B201',
                'type' => 'classe',
                'capacite' => 30,
                'localisation' => 'Bâtiment B - 2ème étage',
                'ressources' => ['tableau' => 'noir'],
                'commentaires' => 'Bonne acoustique.',
            ],
            [
                'nom' => 'Amphi 1',
                'type' => 'amphi',
                'capacite' => 200,
                'localisation' => 'Bâtiment Central - RDC',
                'ressources' => ['sonorisation' => true, 'projecteur' => true],
                'commentaires' => 'Réserver pour conférences ou grands cours.',
            ],
            [
                'nom' => 'Labo Info 1',
                'type' => 'labo',
                'capacite' => 25,
                'localisation' => 'Bâtiment C - RDC',
                'ressources' => ['ordinateurs' => 25, 'reseau' => 'gigabit'],
                'commentaires' => 'Labo informatique équipé.',
            ],
            [
                'nom' => 'Labo Physique 2',
                'type' => 'labo',
                'capacite' => 20,
                'localisation' => 'Bâtiment D - 1er étage',
                'ressources' => ['paillasses' => 10, 'hotte' => true],
                'commentaires' => null,
            ],
        ];

        foreach ($salles as $data) {
            Salle::firstOrCreate(
                ['nom' => $data['nom']],
                [
                    'type' => $data['type'],
                    'capacite' => $data['capacite'] ?? null,
                    'localisation' => $data['localisation'] ?? null,
                    'ressources' => $data['ressources'] ?? null,
                    'commentaires' => $data['commentaires'] ?? null,
                ]
            );
        }
    }
}
