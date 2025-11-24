<?php

namespace App\Http\Controllers;

use App\Models\Stage;
use App\Models\Inscription;
use App\Models\Enseignant;
use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class StageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');

        $stagesPaginated = Stage::with(['inscription.filiere', 'inscription.niveau', 'enseignant', 'anneeAcademique'])
            ->when($search, function ($query) use ($search) {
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

        // Grouper par filière puis par niveau
        $stagesGrouped = $stagesPaginated->getCollection()->groupBy(function ($stage) {
            return $stage->inscription->filiere->nom ?? 'Non défini';
        })->map(function ($filiereStages) {
            return $filiereStages->groupBy(function ($stage) {
                return $stage->inscription->niveau->nom ?? 'Non défini';
            });
        });

        return view('stages.index', compact('stagesGrouped', 'search', 'stagesPaginated'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $inscriptions = Inscription::all();
        $enseignants = Enseignant::all();
        $anneesAcademiques = AnneeAcademique::all();
        return view('stages.create', compact('inscriptions', 'enseignants', 'anneesAcademiques'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id|unique:stages,inscription_id',
            'institution_accueil' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        Stage::create($request->all());

        return redirect()->route('stages.index')->with('success', 'Stage créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stage $stage)
    {
        $stage->load(['inscription.filiere', 'inscription.niveau', 'enseignant', 'anneeAcademique']);
        return view('stages.show', compact('stage'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stage $stage)
    {
        $inscriptions = Inscription::all();
        $enseignants = Enseignant::all();
        $anneesAcademiques = AnneeAcademique::all();
        return view('stages.edit', compact('stage', 'inscriptions', 'enseignants', 'anneesAcademiques'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stage $stage)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id|unique:stages,inscription_id,' . $stage->id,
            'institution_accueil' => 'required|string|max:255',
            'enseignant_id' => 'required|exists:enseignants,id',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date|after_or_equal:date_debut',
        ]);

        $stage->update($request->all());

        return redirect()->route('stages.index')->with('success', 'Stage mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stage $stage)
    {
        $stage->delete();

        return redirect()->route('stages.index')->with('success', 'Stage supprimé avec succès.');
    }
}
