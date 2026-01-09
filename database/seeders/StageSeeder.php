<?php

namespace Database\Seeders;

use App\Models\Stage;
use App\Models\Inscription;
use App\Models\Enseignant;
use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;

class StageSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneeAcademique::where('annee', '2025-2026')->first();
        
        $institutions = [
            'Sonatel',
            'SGBS',
            'Ecobank',
            'Orange Sénégal',
            'Ministère de l\'Économie',
            'CBAO',
            'Total Sénégal',
            'Expresso',
            'DHL Sénégal',
            'Carrefour Market'
        ];

        $inscriptions = Inscription::with(['filiere', 'niveau'])
            ->where('annee_academique_id', $annee->id)
            ->get()
            ->groupBy(function($inscription) {
                return $inscription->filiere_id . '-' . $inscription->niveau_id;
            });

        foreach ($inscriptions as $groupe) {
            $stagiairesPotentiels = $groupe->take(3);
            
            foreach ($stagiairesPotentiels as $inscription) {
                $enseignant = Enseignant::where('niveau_id', $inscription->niveau_id)
                    ->inRandomOrder()
                    ->first();

                if ($enseignant) {
                    $dateDebut = now()->addMonths(rand(1, 6));
                    
                    Stage::create([
                        'inscription_id' => $inscription->id,
                        'institution_accueil' => $institutions[array_rand($institutions)],
                        'enseignant_id' => $enseignant->id,
                        'annee_academique_id' => $annee->id,
                        'date_debut' => $dateDebut,
                        'date_fin' => $dateDebut->copy()->addMonths(rand(2, 4)),
                    ]);
                }
            }
        }
    }
}
