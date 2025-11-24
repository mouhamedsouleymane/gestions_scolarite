<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class AnneeAcademiqueController extends Controller
{
    public function index()
    {
        $annees = AnneeAcademique::withCount('inscriptions')->latest()->get();
        return view('annee-academiques.index', compact('annees'));
    }

    public function create()
    {
        return view('annee-academiques.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'annee' => 'required|unique:annee_academiques|max:9|regex:/^\d{4}-\d{4}$/',
            'est_actuelle' => 'boolean'
        ]);

        // Validation supplémentaire pour les années
        $annees = explode('-', $request->annee);
        if (count($annees) !== 2 || $annees[1] <= $annees[0]) {
            return back()->withErrors(['annee' => 'L\'année de fin doit être supérieure à l\'année de début']);
        }

        // Si on marque cette année comme actuelle, désactiver les autres
        if ($request->est_actuelle) {
            AnneeAcademique::where('est_actuelle', true)->update(['est_actuelle' => false]);
        }

        AnneeAcademique::create($request->all());

        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique créée avec succès.');
    }

    public function show(AnneeAcademique $anneeAcademique)
    {
        $anneeAcademique->loadCount('inscriptions');

        // Paginate inscriptions 20 per page
        $inscriptionsPaginated = $anneeAcademique->inscriptions()->with(['filiere', 'niveau'])->paginate(20);

        // Group paginated inscriptions by filiere|niveau for blade rendering
        $inscriptionsGroupees = $inscriptionsPaginated->getCollection()->groupBy(function($inscription) {
            return $inscription->filiere->nom . '|' . $inscription->niveau->nom;
        });

        // Pass paginated collection along with grouped items separately for pagination links in blade
        return view('annee-academiques.show', compact('anneeAcademique', 'inscriptionsGroupees', 'inscriptionsPaginated'));
    }

    public function edit(AnneeAcademique $anneeAcademique)
    {
        $anneeAcademique->loadCount('inscriptions');
        return view('annee-academiques.edit', compact('anneeAcademique'));
    }

    public function update(Request $request, AnneeAcademique $anneeAcademique)
    {
        $request->validate([
            'annee' => 'required|max:9|regex:/^\d{4}-\d{4}$/|unique:annee_academiques,annee,' . $anneeAcademique->id,
            'est_actuelle' => 'boolean'
        ]);

        // Validation supplémentaire pour les années
        $annees = explode('-', $request->annee);
        if (count($annees) !== 2 || $annees[1] <= $annees[0]) {
            return back()->withErrors(['annee' => 'L\'année de fin doit être supérieure à l\'année de début']);
        }

        // Si on marque cette année comme actuelle, désactiver les autres
        if ($request->est_actuelle) {
            AnneeAcademique::where('est_actuelle', true)
                ->where('id', '!=', $anneeAcademique->id)
                ->update(['est_actuelle' => false]);
        }

        $anneeAcademique->update($request->all());

        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique modifiée avec succès.');
    }

    public function destroy(AnneeAcademique $anneeAcademique)
    {
        // Vérifier si l'année est utilisée dans des inscriptions
        if ($anneeAcademique->inscriptions()->count() > 0) {
            return redirect()->route('annee-academiques.index')
                ->with('error', 'Impossible de supprimer cette année académique car elle est utilisée dans des inscriptions.');
        }

        $anneeAcademique->delete();

        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique supprimée avec succès.');
    }
}