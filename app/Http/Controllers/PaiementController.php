<?php
// app/Http/Controllers/PaiementController.php

namespace App\Http\Controllers;

use App\Models\Paiement;
use App\Models\Inscription;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Illuminate\Support\Facades\Cache;
use App\Jobs\GeneratePdfJob;

class PaiementController extends Controller
{
    /**
     * Affiche la liste des paiements avec recherche et pagination
     *
     * @param Request $request La requête contenant les filtres de recherche
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Construction de la requête avec les relations nécessaires
        $query = Paiement::with([
            'inscription:id,nom,prenom,matricule,filiere_id,niveau_id,annee_academique_id',
            'inscription.filiere:id,nom',
            'inscription.niveau:id,nom'
        ])->select(['id', 'inscription_id', 'montant_a_payer', 'montant_paye', 'montant_restant', 'date_paiement', 'mode_paiement', 'statut'])
          ->whereHas('inscription.anneeAcademique', function($q) {
              $q->where('est_actuelle', true); // Filtrer par année académique actuelle
          });

        // Application du filtre de recherche si présent
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($mainQuery) use ($search) {
                $mainQuery->whereHas('inscription', function($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                      ->orWhere('prenom', 'like', "%{$search}%")
                      ->orWhere('matricule', 'like', "%{$search}%");
                })->orWhere('mode_paiement', 'like', "%{$search}%")
                  ->orWhere('statut', 'like', "%{$search}%");
            });
        }

        // Calcul du total des paiements avec mise en cache (60 secondes)
        $totalPaiements = Cache::remember('total_paiements', 60, function () {
            return Paiement::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->sum('montant_paye') ?? 0;
        });

        // Pagination des résultats (15 par page)
        $paiements = $query->paginate(15);

        return view('paiements.index', compact('paiements', 'totalPaiements'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau paiement
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupère uniquement les étudiants non-boursiers de l'année actuelle
        $inscriptions = Inscription::with(['filiere:id,nom', 'niveau:id,nom'])
            ->select(['id', 'nom', 'prenom', 'matricule', 'filiere_id', 'niveau_id'])
            ->where('boursier', false)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('nom')
            ->get();
        return view('paiements.create', compact('inscriptions'));
    }

    /**
     * Enregistre un nouveau paiement en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant_a_payer' => 'required|numeric|min:0',
            'montant_paye' => 'required|numeric|min:0|lte:montant_a_payer',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string|max:255'
        ], [
            'montant_paye.lte' => 'Le montant payé ne peut pas dépasser le montant à payer.'
        ]);

        // Vérification que l'étudiant n'est pas boursier
        $inscription = Inscription::find($request->inscription_id);
        if ($inscription->boursier) {
            return redirect()->back()->with('error', 'Les étudiants boursiers ne peuvent pas effectuer de paiements.');
        }

        // Création du nouveau paiement
        Paiement::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('paiements.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    /**
     * Affiche les détails d'un paiement spécifique
     *
     * @param Paiement $paiement Le paiement à afficher
     * @return \Illuminate\View\View
     */
    public function show(Paiement $paiement)
    {
        return view('paiements.show', compact('paiement'));
    }

    /**
     * Affiche le formulaire d'édition d'un paiement
     *
     * @param Paiement $paiement Le paiement à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Paiement $paiement)
    {
        // Charge les relations nécessaires pour l'affichage
        $paiement->load(['inscription:id,nom,prenom,matricule,filiere_id,niveau_id', 'inscription.filiere:id,nom', 'inscription.Niveau:id,nom']);

        // Récupère la liste des inscriptions non-boursières pour la liste déroulante
        $inscriptions = Inscription::select(['id', 'nom', 'prenom', 'matricule'])
            ->where('boursier', false)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('nom')
            ->get();
        return view('paiements.edit', compact('paiement', 'inscriptions'));
    }

    /**
     * Met à jour un paiement existant
     *
     * @param Request $request Les données du formulaire
     * @param Paiement $paiement Le paiement à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Paiement $paiement)
    {
        // Validation des données du formulaire
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant_a_payer' => 'required|numeric|min:0',
            'montant_paye' => 'required|numeric|min:0|lte:montant_a_payer',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string|max:255'
        ], [
            'montant_paye.lte' => 'Le montant payé ne peut pas dépasser le montant à payer.'
        ]);

        // Mise à jour du paiement
        $paiement->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('paiements.index')
            ->with('success', 'Paiement modifié avec succès.');
    }

    /**
     * Supprime un paiement de la base de données
     *
     * @param Paiement $paiement Le paiement à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Paiement $paiement)
    {
        // Suppression du paiement
        $paiement->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('paiements.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }

    public function exportPdf(Request $request, $id)
    {
        $paiement = Paiement::with('inscription.filiere', 'inscription.niveau')->find($id);

        if ($paiement) {
            // Export a specific paiement
            $inscription = $paiement->inscription;
            $paiements = collect([$paiement]);
            $pdf = PDF::loadView('paiements.export', compact('inscription', 'paiements'));
            return $pdf->download('paiement_' . $paiement->id . '.pdf');
        } else {
            // Export all paiements for a specific student
            $inscription = Inscription::with(['filiere', 'niveau'])->findOrFail($id);
            $paiements = Paiement::where('inscription_id', $id)->get();

            $pdf = PDF::loadView('paiements.export', compact('inscription', 'paiements'));
            return $pdf->download('paiements_etudiant_' . $inscription->matricule . '.pdf');
        }
    }

    public function exportPdfAsJob(Paiement $paiement)
    {
        // Dispatch the job to generate the PDF
        GeneratePdfJob::dispatch($paiement);

        return redirect()->route('paiements.index')
            ->with('success', 'La génération du PDF a été planifiée. Vous le trouverez bientôt dans les fichiers générés.');
    }

    public function exportGroupPdf(Request $request)
    {
        $filiere = $request->get('filiere');
        $niveau = $request->get('niveau');
        
        if (!$filiere || !$niveau) {
            return response()->json(['error' => 'Paramètres manquants'], 400);
        }

        $paiements = Paiement::with([
            'inscription.filiere',
            'inscription.niveau'
        ])
        ->whereHas('inscription.filiere', fn($q) => $q->where('nom', $filiere))
        ->whereHas('inscription.niveau', fn($q) => $q->where('nom', $niveau))
        ->whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))
        ->get();

        if ($paiements->isEmpty()) {
            return response()->json(['error' => 'Aucun paiement trouvé'], 404);
        }

        $filiereNiveau = $filiere . ' - ' . $niveau;
        $pdf = PDF::loadView('paiements.export-group', compact('paiements', 'filiereNiveau'));

        return $pdf->download('paiements_' . str_replace(' ', '_', $filiereNiveau) . '.pdf');
    }
}
