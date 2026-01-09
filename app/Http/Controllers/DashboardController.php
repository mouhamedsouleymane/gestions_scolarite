<?php

namespace App\Http\Controllers;

use App\Models\{Inscription, Filiere, Paiement, Enseignant, Note, Alerte, EmploiDuTemps};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Cache};

class DashboardController extends Controller
{
    /**
     * Affiche le tableau de bord principal avec statistiques et activités
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Calcul des statistiques principales avec mise en cache (5 minutes)
        $stats = Cache::remember('dashboard_stats', 300, function() {
            return [
                // Nombre total d'étudiants inscrits pour l'année actuelle
                'etudiants' => Inscription::whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))->count(),
                // Nombre total d'enseignants
                'enseignants' => Enseignant::count(),
                // Nombre total de filières
                'filieres' => Filiere::count(),
                // Montant total des paiements pour l'année actuelle
                'paiements_total' => Paiement::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->sum('montant_paye') ?? 0,
                // Nombre d'étudiants boursiers pour l'année actuelle
                'boursiers' => Inscription::where('boursier', true)->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))->count(),
                // Moyenne générale des notes pour l'année actuelle
                'notes_moyenne' => Note::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->avg('moyenne') ?? 0,
                // Nombre d'alertes non lues
                'alertes_non_lues' => Alerte::where('lu', false)->count()
            ];
        });

        // Répartition des étudiants par filière avec mise en cache (5 minutes)
        $repartition = Cache::remember('dashboard_repartition', 300, function() {
            return DB::table('inscriptions')
                ->join('filieres', 'inscriptions.filiere_id', '=', 'filieres.id')
                ->join('annee_academiques', 'inscriptions.annee_academique_id', '=', 'annee_academiques.id')
                ->where('annee_academiques.est_actuelle', true)
                ->select('filieres.nom', DB::raw('count(*) as total'))
                ->groupBy('filieres.nom')
                ->get();
        });

        // Récupération des activités à venir (emploi du temps)
        $maintenant = now();
        $jourActuel = strtolower($maintenant->locale('fr')->dayName);
        $heureActuelle = $maintenant->format('H:i:s');
        
        // Activités futures groupées par filière et niveau (limité à 5)
        $activites = EmploiDuTemps::with(['matiere:id,nom', 'enseignant:id,nom,prenom', 'filiere:id,nom', 'niveau:id,nom'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('date_debut_semaine', '<=', $maintenant)
            ->where('date_fin_semaine', '>=', $maintenant)
            ->where(function($query) use ($jourActuel, $heureActuelle) {
                // Activités des jours suivants ou du jour actuel mais pas encore terminées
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