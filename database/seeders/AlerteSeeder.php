<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Alerte, Inscription, Paiement};

class AlerteSeeder extends Seeder
{
    public function run()
    {
        $inscriptions = Inscription::limit(5)->get();
        $paiements = Paiement::limit(3)->get();

        // Alertes de paiement
        Alerte::create([
            'type' => 'retard_paiement',
            'titre' => 'Paiement en retard',
            'message' => 'L\'étudiant Jean Dupont a un paiement en retard de 15 jours.',
            'inscription_id' => $inscriptions->first()?->id,
            'priorite' => 'haute',
            'lu' => false
        ]);

        Alerte::create([
            'type' => 'retard_paiement',
            'titre' => 'Paiement partiel reçu',
            'message' => 'Paiement partiel de 50 000 FCFA reçu pour Marie Martin.',
            'paiement_id' => $paiements->first()?->id,
            'priorite' => 'moyenne',
            'lu' => false
        ]);

        // Alertes de notes
        Alerte::create([
            'type' => 'note_faible',
            'titre' => 'Note faible détectée',
            'message' => 'Paul Bernard a obtenu une note de 5/20 en Mathématiques.',
            'inscription_id' => $inscriptions->skip(1)->first()?->id,
            'priorite' => 'moyenne',
            'lu' => true
        ]);

        Alerte::create([
            'type' => 'note_faible',
            'titre' => 'Moyenne générale faible',
            'message' => 'Sophie Dubois a une moyenne générale de 8/20.',
            'inscription_id' => $inscriptions->skip(2)->first()?->id,
            'priorite' => 'haute',
            'lu' => false
        ]);

        // Alertes d'absence
        Alerte::create([
            'type' => 'absence',
            'titre' => 'Absence répétée',
            'message' => 'Marc Durand a été absent 5 fois ce mois-ci.',
            'inscription_id' => $inscriptions->skip(3)->first()?->id,
            'priorite' => 'moyenne',
            'lu' => true
        ]);

        Alerte::create([
            'type' => 'retard_paiement',
            'titre' => 'Paiement urgent requis',
            'message' => 'Plusieurs étudiants ont des arriérés de plus de 30 jours.',
            'priorite' => 'haute',
            'lu' => false
        ]);

        Alerte::create([
            'type' => 'absence',
            'titre' => 'Absence non justifiée',
            'message' => 'Lisa Martin était absente sans justification hier.',
            'inscription_id' => $inscriptions->skip(4)->first()?->id,
            'priorite' => 'basse',
            'lu' => false
        ]);
    }
}