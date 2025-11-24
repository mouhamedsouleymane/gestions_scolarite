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
    public function index(Request $request)
    {
        $query = Paiement::with([
            'inscription:id,nom,prenom,matricule,filiere_id,niveau_id,annee_academique_id',
            'inscription.filiere:id,nom',
            'inscription.niveau:id,nom'
        ])->select(['id', 'inscription_id', 'montant_paye', 'date_paiement', 'mode_paiement', 'statut'])
          ->whereHas('inscription.anneeAcademique', function($q) {
              $q->where('est_actuelle', true);
          });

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

        $totalPaiements = Cache::remember('total_paiements', 60, function () {
            return Paiement::whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))->sum('montant_paye') ?? 0;
        });

        $paiements = $query->paginate(15);

        return view('paiements.index', compact('paiements', 'totalPaiements'));
    }

    public function create()
    {
        $inscriptions = Inscription::with(['filiere:id,nom', 'niveau:id,nom'])
            ->select(['id', 'nom', 'prenom', 'matricule', 'filiere_id', 'niveau_id'])
            ->where('boursier', false)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('nom')
            ->get();
        return view('paiements.create', compact('inscriptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant_a_payer' => 'required|numeric|min:0',
            'montant_paye' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string|max:255'
        ]);

        $inscription = Inscription::find($request->inscription_id);
        if ($inscription->boursier) {
            return redirect()->back()->with('error', 'Les étudiants boursiers ne peuvent pas effectuer de paiements.');
        }

        Paiement::create($request->all());

        return redirect()->route('paiements.index')
            ->with('success', 'Paiement enregistré avec succès.');
    }

    public function show(Paiement $paiement)
    {
        return view('paiements.show', compact('paiement'));
    }

    public function edit(Paiement $paiement)
    {
        $paiement->load(['inscription:id,nom,prenom,matricule,filiere_id,niveau_id', 'inscription.filiere:id,nom', 'inscription.Niveau:id,nom']);
        $inscriptions = Inscription::select(['id', 'nom', 'prenom', 'matricule'])
            ->where('boursier', false)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('nom')
            ->get();
        return view('paiements.edit', compact('paiement', 'inscriptions'));
    }

    public function update(Request $request, Paiement $paiement)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'montant_a_payer' => 'required|numeric|min:0',
            'montant_paye' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'required|string|max:255'
        ]);

        $paiement->update($request->all());

        return redirect()->route('paiements.index')
            ->with('success', 'Paiement modifié avec succès.');
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();

        return redirect()->route('paiements.index')
            ->with('success', 'Paiement supprimé avec succès.');
    }

    public function exportPdf(Request $request, $id)
    {
        $paiement = Paiement::find($id);

        if ($paiement) {
            // Export a specific paiement
            $pdf = PDF::loadView('paiements.export', compact('paiement'));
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
        $filiereNiveau = $request->query('filiereNiveau');

        // Expected format: "FiliereName - NiveauName"
        if (!$filiereNiveau || !str_contains($filiereNiveau, ' - ')) {
            return redirect()->route('paiements.index')->with('error', 'Paramètre filiereNiveau invalide pour l\'export PDF.');
        }

        [$filiereNom, $niveauNom] = array_map('trim', explode(' - ', $filiereNiveau));

        $paiements = Paiement::with([
            'inscription:id,nom,prenom,matricule,filiere_id,niveau_id',
            'inscription.filiere:id,nom',
            'inscription.niveau:id,nom'
        ])
        ->whereHas('inscription.filiere', fn($q) => $q->where('nom', $filiereNom))
        ->whereHas('inscription.niveau', fn($q) => $q->where('nom', $niveauNom))
        ->whereHas('inscription.anneeAcademique', fn($q) => $q->where('est_actuelle', true))
        ->get();

        if ($paiements->isEmpty()) {
            return redirect()->route('paiements.index')->with('error', 'Aucun paiement trouvé pour ce groupe.');
        }

        $pdf = PDF::loadView('paiements.export-group', compact('paiements', 'filiereNiveau'));

        return $pdf->download('paiements_groupe_' . str_replace([' ', '-'], '_', $filiereNiveau) . '.pdf');
    }
}
