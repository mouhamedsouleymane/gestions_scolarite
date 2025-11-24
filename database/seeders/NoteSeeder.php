<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Note;

class NoteSeeder extends Seeder
{
    public function run()
    {
        $notes = [
            // Notes pour KOUAME Jean (INF L1 S1)
            ['inscription_id' => 1, 'matiere_id' => 1, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 15.5, 'coefficient' => 3],
            ['inscription_id' => 1, 'matiere_id' => 2, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 12.0, 'coefficient' => 2],
            ['inscription_id' => 1, 'matiere_id' => 3, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 14.5, 'coefficient' => 2],
            
            // Notes pour TRAORE Marie (INF L1 S1)
            ['inscription_id' => 2, 'matiere_id' => 1, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 16.0, 'coefficient' => 3],
            ['inscription_id' => 2, 'matiere_id' => 2, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 13.5, 'coefficient' => 2],
            ['inscription_id' => 2, 'matiere_id' => 3, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 1, 'annee_academique_id' => 2, 'note' => 15.0, 'coefficient' => 2],
            
            // Notes pour KONE Paul (GES L1 S1)
            ['inscription_id' => 3, 'matiere_id' => 6, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 2, 'annee_academique_id' => 2, 'note' => 11.5, 'coefficient' => 3],
            ['inscription_id' => 3, 'matiere_id' => 7, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 2, 'annee_academique_id' => 2, 'note' => 13.0, 'coefficient' => 2],
            
            // Notes pour BAMBA Fatou (GES L1 S1)
            ['inscription_id' => 4, 'matiere_id' => 6, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 2, 'annee_academique_id' => 2, 'note' => 17.0, 'coefficient' => 3],
            ['inscription_id' => 4, 'matiere_id' => 7, 'semestre_id' => 1, 'niveau_id' => 1, 'filiere_id' => 2, 'annee_academique_id' => 2, 'note' => 15.5, 'coefficient' => 2],
        ];

        foreach ($notes as $note) {
            Note::firstOrCreate(
                [
                    'inscription_id' => $note['inscription_id'],
                    'matiere_id' => $note['matiere_id'],
                    'semestre_id' => $note['semestre_id']
                ],
                $note
            );
        }
    }
}