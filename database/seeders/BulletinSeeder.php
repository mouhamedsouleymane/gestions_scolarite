<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Bulletin;

class BulletinSeeder extends Seeder
{
    public function run()
    {
        $bulletins = [
            [
                'inscription_id' => 1,
                'semestre_id' => 1,
                'notes' => [
                    ['matiere_id' => 1, 'note' => 15.5, 'coefficient' => 3],
                    ['matiere_id' => 2, 'note' => 12.0, 'coefficient' => 2],
                    ['matiere_id' => 3, 'note' => 14.5, 'coefficient' => 2]
                ],
                'moyenne' => 14.21,
                'moyenne_generale' => 14.21,
                'statut' => 'valide',
                'rang' => 2,
                'effectif_classe' => 2
            ],
            [
                'inscription_id' => 2,
                'semestre_id' => 1,
                'notes' => [
                    ['matiere_id' => 1, 'note' => 16.0, 'coefficient' => 3],
                    ['matiere_id' => 2, 'note' => 13.5, 'coefficient' => 2],
                    ['matiere_id' => 3, 'note' => 15.0, 'coefficient' => 2]
                ],
                'moyenne' => 15.07,
                'moyenne_generale' => 15.07,
                'statut' => 'valide',
                'rang' => 1,
                'effectif_classe' => 2
            ],
            [
                'inscription_id' => 3,
                'semestre_id' => 1,
                'notes' => [
                    ['matiere_id' => 6, 'note' => 11.5, 'coefficient' => 3],
                    ['matiere_id' => 7, 'note' => 13.0, 'coefficient' => 2]
                ],
                'moyenne' => 12.0,
                'moyenne_generale' => 12.0,
                'statut' => 'valide',
                'rang' => 2,
                'effectif_classe' => 2
            ],
            [
                'inscription_id' => 4,
                'semestre_id' => 1,
                'notes' => [
                    ['matiere_id' => 6, 'note' => 17.0, 'coefficient' => 3],
                    ['matiere_id' => 7, 'note' => 15.5, 'coefficient' => 2]
                ],
                'moyenne' => 16.4,
                'moyenne_generale' => 16.4,
                'statut' => 'valide',
                'rang' => 1,
                'effectif_classe' => 2
            ]
        ];

        foreach ($bulletins as $bulletin) {
            Bulletin::firstOrCreate(
                [
                    'inscription_id' => $bulletin['inscription_id'],
                    'semestre_id' => $bulletin['semestre_id']
                ],
                $bulletin
            );
        }
    }
}