<?php

namespace Database\Seeders;

use App\Models\Paiement;
use App\Models\Inscription;
use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;

class PaiementSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneeAcademique::where('annee', '2025-2026')->first();
        
        $inscriptions = Inscription::where('annee_academique_id', $annee->id)
            ->where('boursier', false)
            ->get();

        $modesPaiement = ['espèces', 'chèque', 'virement', 'mobile'];

        foreach ($inscriptions as $inscription) {
            $montantAPayer = rand(300000, 500000);
            $montantPaye = rand(0, $montantAPayer);
            
            Paiement::create([
                'inscription_id' => $inscription->id,
                'montant_a_payer' => $montantAPayer,
                'montant_paye' => $montantPaye,
                'date_paiement' => now()->subDays(rand(1, 90)),
                'mode_paiement' => $modesPaiement[array_rand($modesPaiement)],
            ]);
        }
    }
}
