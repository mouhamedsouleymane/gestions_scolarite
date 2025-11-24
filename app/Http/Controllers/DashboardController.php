<?php

namespace App\Http\Controllers;

use App\Models\{Inscription, Filiere, Paiement, Enseignant, Note, Alerte, EmploiDuTemps};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Cache};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = Cache::remember('dashboard_stats', 300, function() {
            return [
                'etudiants' => Inscription::whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))->count(),
                'enseignants' => Enseignant::count(),
                'filieres' => Filiere::count(),
                'paiements_total' => Paiement::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->sum('montant_paye') ?? 0,
                'boursiers' => Inscription::where('boursier', true)->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))->count(),
                'notes_moyenne' => Note::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->avg('moyenne') ?? 0,
                'alertes_non_lues' => Alerte::where('lu', false)->count()
            ];
        });

        $repartition = Cache::remember('dashboard_repartition', 300, function() {
            return DB::table('inscriptions')
                ->join('filieres', 'inscriptions.filiere_id', '=', 'filieres.id')
                ->join('annee_academiques', 'inscriptions.annee_academique_id', '=', 'annee_academiques.id')
                ->where('annee_academiques.est_actuelle', true)
                ->select('filieres.nom', DB::raw('count(*) as total'))
                ->groupBy('filieres.nom')
                ->get();
        });

        $maintenant = now();
        $jourActuel = strtolower($maintenant->locale('fr')->dayName);
        $heureActuelle = $maintenant->format('H:i:s');
        
        $activites = EmploiDuTemps::with(['matiere:id,nom', 'enseignant:id,nom,prenom', 'filiere:id,nom', 'niveau:id,nom'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('date_debut_semaine', '<=', $maintenant)
            ->where('date_fin_semaine', '>=', $maintenant)
            ->where(function($query) use ($jourActuel, $heureActuelle) {
                $query->where('jour_semaine', '>', $jourActuel)
                      ->orWhere(function($q) use ($jourActuel, $heureActuelle) {
                          $q->where('jour_semaine', $jourActuel)
                            ->whereTime('heure_fin', '>', $heureActuelle);
                      });
            })
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get()
            ->groupBy(['filiere.nom', 'niveau.nom'])
            ->take(5);

        return view('dashboard', compact('stats', 'repartition', 'activites'));
    }
}