<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{Paiement, Alerte};
use Carbon\Carbon;

class VerifierRetardsPaiements extends Command
{
    protected $signature = 'alertes:retards-paiements';
    protected $description = 'Vérifier les retards de paiements et créer des alertes';

    public function handle()
    {
        $retards = Paiement::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('statut', 'partiel')
            ->where('created_at', '<', Carbon::now()->subDays(30))
            ->whereDoesntHave('alertes', fn($q) => $q->where('type', 'retard_paiement')->where('created_at', '>', Carbon::now()->subDays(7)))
            ->with('inscription')
            ->get();

        foreach ($retards as $paiement) {
            $joursRetard = Carbon::parse($paiement->created_at)->diffInDays(Carbon::now());
            
            Alerte::create([
                'type' => 'retard_paiement',
                'titre' => 'Retard de paiement',
                'message' => "L'étudiant {$paiement->inscription->nom} {$paiement->inscription->prenom} a un retard de paiement de {$joursRetard} jours. Montant restant: " . number_format($paiement->montant_restant) . " FCFA",
                'inscription_id' => $paiement->inscription_id,
                'paiement_id' => $paiement->id,
                'priorite' => $joursRetard > 60 ? 'haute' : ($joursRetard > 30 ? 'moyenne' : 'basse')
            ]);
        }

        $this->info("Vérification terminée. {$retards->count()} alertes créées.");
    }
}