<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Paiement;
use App\Models\Inscription;

class PaiementSeeder extends Seeder
{
    public function run()
    {
        $inscriptionsNonBoursiers = Inscription::where('boursier', false)->get();
        $modesPaiement = ['Espèces', 'Chèque', 'Virement', 'Mobile'];
        
        foreach ($inscriptionsNonBoursiers as $inscription) {
            $montantAPayer = rand(200000, 500000);
            $montantPaye = rand(0, $montantAPayer);
            
            Paiement::create([
                'inscription_id' => $inscription->id,
                'montant_a_payer' => $montantAPayer,
                'montant_paye' => $montantPaye,
                'date_paiement' => now()->subDays(rand(1, 365)),
                'mode_paiement' => $modesPaiement[array_rand($modesPaiement)]
            ]);
        }
    }
}