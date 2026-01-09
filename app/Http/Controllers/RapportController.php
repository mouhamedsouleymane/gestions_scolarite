<?php

namespace App\Http\Controllers;

use App\Models\{Inscription, Paiement, Enseignant, Note, Filiere, AnneeAcademique};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Cache;

class RapportController extends Controller
{
    /**
     * Affiche la page d'accueil des rapports
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('rapports.index');
    }

    /**
     * Génère le rapport des inscriptions avec statistiques
     *
     * @param Request $request La requête pour l'export PDF
     * @return \Illuminate\View\View|\Barryvdh\DomPDF\PDF
     */
    public function inscriptions(Request $request)
    {
        // Récupère toutes les inscriptions de l'année actuelle avec relations
        $inscriptions = Inscription::with(['filiere:id,nom', 'niveau:id,nom', 'anneeAcademique:id,annee'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->get();

        // Groupement hiérarchique par filière puis par niveau
        $groupedInscriptions = $inscriptions->groupBy('filiere.nom')
            ->map(fn($filiereGroup) => $filiereGroup->groupBy('niveau.nom'));

        // Calcul des statistiques globales
        $stats = [
            'total' => $inscriptions->count(),
            'boursiers' => $inscriptions->where('boursier', true)->count(),
            'payants' => $inscriptions->where('boursier', false)->count(),
            'par_filiere' => $inscriptions->groupBy('filiere.nom')->map->count(),
            'par_niveau' => $inscriptions->groupBy('niveau.nom')->map->count()
        ];

        // Export PDF si demandé
        if ($request->has('export')) {
            $pdf = PDF::loadView('rapports.inscriptions-pdf', compact('groupedInscriptions', 'stats'));
            return $pdf->download('rapport-inscriptions-' . date('Y-m-d') . '.pdf');
        }

        return view('rapports.inscriptions', compact('groupedInscriptions', 'stats'));
    }

    public function bulletins(Request $request)
    {
        $bulletins = collect(DB::select("
            SELECT DISTINCT
                i.matricule,
                i.nom,
                i.prenom,
                f.nom as filiere,
                n.nom as niveau,
                s.nom as semestre,
                AVG(notes.moyenne) as moyenne
            FROM inscriptions i
            JOIN filieres f ON i.filiere_id = f.id
            JOIN niveaux n ON i.niveau_id = n.id
            JOIN annee_academiques aa ON i.annee_academique_id = aa.id
            JOIN notes ON i.id = notes.inscription_id
            JOIN semestres s ON notes.semestre_id = s.id
            WHERE aa.est_actuelle = 1
            AND notes.moyenne IS NOT NULL
            AND (
                SELECT COUNT(*) FROM notes n2
                WHERE n2.inscription_id = i.id
                AND n2.semestre_id = s.id
                AND n2.moyenne IS NOT NULL
            ) = (
                SELECT COUNT(*) FROM matieres m
                WHERE m.filiere_id = i.filiere_id
                AND m.niveau_id = i.niveau_id
            )
            GROUP BY i.id, s.id, i.matricule, i.nom, i.prenom, f.nom, n.nom, s.nom
        "));

        // Grouper par filière puis par niveau
        $groupedBulletins = $bulletins->groupBy('filiere')
            ->map(fn($filiereGroup) => $filiereGroup->groupBy('niveau'));

        $stats = [
            'total' => $bulletins->count(),
            'admis' => $bulletins->where('moyenne', '>=', 10)->count(),
            'echecs' => $bulletins->where('moyenne', '<', 10)->count(),
            'moyenne_generale' => $bulletins->avg('moyenne')
        ];

        // récupérer les filières et années pour les filtres
        $filieres = Filiere::select('id', 'nom')->orderBy('nom')->get();
        $annees = AnneeAcademique::select('id', 'annee')->orderByDesc('annee')->get();

        if ($request->has('export')) {
            $pdf = PDF::loadView('rapports.bulletins-pdf', compact('groupedBulletins', 'stats'));
            return $pdf->download('rapport-bulletins-' . date('Y-m-d') . '.pdf');
        }

        return view('rapports.bulletins', compact('groupedBulletins', 'stats', 'filieres', 'annees'));
    }

    public function paiements(Request $request)
    {
        $query = Paiement::with([
            'inscription:id,matricule,nom,prenom,filiere_id,niveau_id',
            'inscription.filiere:id,nom',
            'inscription.niveau:id,nom'
        ])
        ->whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true));

        if ($request->filled('filiere') && $request->filled('niveau')) {
            $filiere = $request->filiere;
            $niveau = $request->niveau;
            $query->whereHas('inscription.filiere', fn($q) => $q->where('nom', $filiere))
                  ->whereHas('inscription.niveau', fn($q) => $q->where('nom', $niveau));
        }

if ($request->has('export')) {
    $perPage = 20;
    $page = $request->get('page', 1);
    $paiements = $query->paginate($perPage, ['*'], 'page', $page);

    // Ensure template receives $paiements variable as well for compatibility
    $groupedPaiements = [];
    foreach ($paiements as $paiement) {
        $filiereNom = $paiement->inscription->filiere->nom;
        $niveauNom = $paiement->inscription->niveau->nom;
        $key = $filiereNom . '|' . $niveauNom;

        if (!isset($groupedPaiements[$key])) {
            $groupedPaiements[$key] = [
                'filiere' => $filiereNom,
                'niveau' => $niveauNom,
                'paiements' => [],
                'stats' => [
                    'total_paiements' => 0,
                    'montant_total' => 0,
                    'montant_attendu' => 0,
                    'montant_restant' => 0,
                ],
            ];
        }

        $groupedPaiements[$key]['paiements'][] = $paiement;
        $groupedPaiements[$key]['stats']['total_paiements']++;
        $groupedPaiements[$key]['stats']['montant_total'] += $paiement->montant_paye;
        $groupedPaiements[$key]['stats']['montant_attendu'] += $paiement->montant_a_payer;
        $groupedPaiements[$key]['stats']['montant_restant'] += $paiement->montant_restant;
    }

    $stats = [
        'total_paiements' => $paiements->total(),
        'montant_total' => $paiements->sum('montant_paye'),
        'montant_attendu' => $paiements->sum('montant_a_payer'),
        'montant_restant' => $paiements->sum('montant_restant'),
        'complets' => $paiements->where('statut', 'complet')->count(),
        'partiels' => $paiements->where('statut', 'partiel')->count()
    ];

    ini_set('memory_limit', '512M');

    $pdf = PDF::loadView('rapports.paiements-pdf', compact('groupedPaiements', 'paiements', 'stats', 'request'));

    $filename = 'rapport-paiements-' . date('Y-m-d') . '.pdf';
    if ($request->filled('filiere') && $request->filled('niveau')) {
        $filename = 'rapport-paiements-' . \Illuminate\Support\Str::slug($request->filiere) . '-' . \Illuminate\Support\Str::slug($request->niveau) . '-' . date('Y-m-d') . '.pdf';
    }

    return $pdf->download($filename);
        }

        $paiements = $query->paginate(15);

        $stats = [
            'total_paiements' => $paiements->total(),
            'montant_total' => $paiements->sum('montant_paye'),
            'montant_attendu' => $paiements->sum('montant_a_payer'),
            'montant_restant' => $paiements->sum('montant_restant'),
            'complets' => $paiements->where('statut', 'complet')->count(),
            'partiels' => $paiements->where('statut', 'partiel')->count()
        ];

        return view('rapports.paiements', compact('paiements', 'stats'));
    }

    public function enseignants(Request $request)
    {
        $enseignants = Enseignant::with(['matiere:id,nom,filiere_id,niveau_id', 'matiere.filiere:id,nom', 'matiere.niveau:id,nom'])
            ->get();

        $stats = [
            'total' => $enseignants->count(),
            'avec_matieres' => $enseignants->filter(fn($e) => $e->matiere)->count(),
            'sans_matieres' => $enseignants->filter(fn($e) => !$e->matiere)->count(),
            'matieres_total' => $enseignants->filter(fn($e) => $e->matiere)->count()
        ];

        if ($request->has('export')) {
            $pdf = PDF::loadView('rapports.enseignants-pdf', compact('enseignants', 'stats'));
            return $pdf->download('rapport-enseignants-' . date('Y-m-d') . '.pdf');
        }

        return view('rapports.enseignants', compact('enseignants', 'stats'));
    }

    /**
     * Endpoint JSON pour le taux de réussite par filière
     */
    public function apiBulletins(Request $request)
    {
        $annee = $request->get('annee'); // id de AnneeAcademique
        $filiereId = $request->get('filiere'); // id de Filiere

        $cacheKey = 'rapports:bulletins:stats:' . ($annee ?? 'current') . ':' . ($filiereId ?? 'all');

        $data = Cache::remember($cacheKey, 300, function () use ($annee, $filiereId) {
            $query = DB::table('inscriptions as i')
                ->join('filieres as f', 'i.filiere_id', '=', 'f.id')
                ->join('annee_academiques as aa', 'i.annee_academique_id', '=', 'aa.id')
                ->join('notes', 'i.id', '=', 'notes.inscription_id')
                ->whereNotNull('notes.moyenne');

            if ($annee) {
                $query->where('aa.id', $annee);
            } else {
                $query->where('aa.est_actuelle', 1);
            }

            if ($filiereId) {
                $query->where('f.id', $filiereId);
            }

            $results = $query->select('i.id as inscription_id', 'f.id as filiere_id', 'f.nom as filiere', DB::raw('AVG(notes.moyenne) as moyenne'))
                ->groupBy('i.id', 'f.id', 'f.nom')
                ->get();

            // Agréger par filière
            $grouped = $results->groupBy('filiere')->map(function ($items, $filiere) {
                $total = $items->count();
                $admis = $items->where('moyenne', '>=', 10)->count();
                $taux = $total > 0 ? round(($admis / $total) * 100, 2) : 0;
                return [
                    'filiere' => $filiere,
                    'total' => $total,
                    'admis' => $admis,
                    'taux_reussite' => $taux
                ];
            })->values();

            return ['by_filiere' => $grouped];
        });

        return response()->json($data);
    }
}
