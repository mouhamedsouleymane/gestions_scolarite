<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Inscription;
use App\Models\Enseignant;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class StageController extends Controller
{
    /**
     * Affiche la liste des stages avec recherche et groupement
     *
     * @param Request $request La requête contenant les filtres de recherche
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        // Récupère les stages avec relations et filtre de recherche
        $stagesPaginated = Stage::with(['inscription.filiere', 'inscription.niveau', 'enseignant', 'anneeAcademique'])
            ->when($search, function ($query) use ($search) {
                // Recherche multi-critères : étudiant, institution, enseignant
                $query->whereHas('inscription', function ($q) use ($search) {
                    $q->where('matricule', 'like', '%' . $search . '%')
                        ->orWhere('nom', 'like', '%' . $search . '%')
                        ->orWhere('prenom', 'like', '%' . $search . '%');
                })
                    ->orWhere('institution_accueil', 'like', '%' . $search . '%')
                    ->orWhereHas('enseignant', function ($q) use ($search) {
                        $q->where('nom', 'like', '%' . $search . '%')
                            ->orWhere('prenom', 'like', '%' . $search . '%');
                    });
            })
            ->paginate(20);

        // Groupement hiérarchique par filière puis par niveau
        $stagesGrouped = $stagesPaginated->getCollection()->groupBy(function ($stage) {
            return data_get($stage, 'inscription.filiere.nom', 'Non défini');
        })->map(function ($filiereStages) {
            return $filiereStages->groupBy(function ($stage) {
                return data_get($stage, 'inscription.niveau.nom', 'Non défini');
            });
        });

        return view('stages.index', compact('stagesGrouped', 'search', 'stagesPaginated'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau stage
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupère les données pour les listes déroulantes
        $inscriptions = Inscription::all();
        $enseignants = Enseignant::all();
        $anneesAcademiques = AnneeAcademique::all();
        return view('stages.create', compact('inscriptions', 'enseignants', 'anneesAcademiques'));
    }

    /**
     * Enregistre un nouveau stage en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation avec contrainte d'unicité : un étudiant ne peut avoir qu'un stage
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id|unique:stages,inscription_id',
            'institution_accueil' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        // Création du nouveau stage
        Stage::create($request->all());

        return redirect()->route('stages.index')->with('success', 'Stage créé avec succès.');
    }

    /**
     * Affiche les détails d'un stage spécifique
     *
     * @param Stage $stage Le stage à afficher
     * @return \Illuminate\View\View
     */
    public function show(Stage $stage)
    {
        // Charge toutes les relations nécessaires pour l'affichage
        $stage->load(['inscription.filiere', 'inscription.niveau', 'enseignant', 'anneeAcademique']);
        return view('stages.show', compact('stage'));
    }

    /**
     * Affiche le formulaire d'édition d'un stage
     *
     * @param Stage $stage Le stage à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Stage $stage)
    {
        // Récupère les données pour les listes déroulantes
        $inscriptions = Inscription::all();
        $enseignants = Enseignant::all();
        $anneesAcademiques = AnneeAcademique::all();
        return view('stages.edit', compact('stage', 'inscriptions', 'enseignants', 'anneesAcademiques'));
    }

    /**
     * Met à jour un stage existant
     *
     * @param Request $request Les données du formulaire
     * @param Stage $stage Le stage à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Stage $stage)
    {
        // Validation avec exclusion du stage actuel pour l'unicité
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id|unique:stages,inscription_id,' . $stage->id,
            'institution_accueil' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        // Mise à jour du stage
        $stage->update($request->all());

        return redirect()->route('stages.index')->with('success', 'Stage mis à jour avec succès.');
    }

    /**
     * Supprime un stage de la base de données
     *
     * @param Stage $stage Le stage à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Stage $stage)
    {
        // Suppression du stage
        $stage->delete();

        return redirect()->route('stages.index')->with('success', 'Stage supprimé avec succès.');
    }

    /**
     * Génère la lettre de recommandation PDF pour un stage
     *
     * @param Stage $stage Le stage pour lequel générer la lettre
     * @return \Barryvdh\DomPDF\PDF
     */
    public function lettreRecommandation(Stage $stage)
    {
        // Charge toutes les relations nécessaires
        $stage->load(['inscription.filiere', 'inscription.niveau', 'enseignant', 'anneeAcademique']);

        // Génère le PDF avec la vue dédiée
        $pdf = Pdf::loadView('stages.lettre-recommandation', compact('stage'));

        // Télécharge le PDF avec un nom personnalisé
        $filename = 'lettre-recommandation-' . data_get($stage, 'inscription.matricule', 'inconnu') . '.pdf';
        return $pdf->download($filename);
    }
}
