<?php

namespace App\Http\Controllers;

use App\Models\AnneeAcademique;
use Illuminate\Http\Request;

class AnneeAcademiqueController extends Controller
{
    /**
     * Affiche la liste des années académiques avec le nombre d'inscriptions
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère toutes les années académiques avec le nombre d'inscriptions
        // Trie par ordre décroissant (les plus récentes en premier)
        $annees = AnneeAcademique::withCount('inscriptions')->latest()->get();

        // Retourne la vue avec la liste des années
        return view('annee-academiques.index', compact('annees'));
    }

    /**
     * Affiche le formulaire de création d'une année académique
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('annee-academiques.create');
    }

    /**
     * Stocke une nouvelle année académique
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'annee' => 'required|unique:annee_academiques|max:9|regex:/^\d{4}-\d{4}$/',
            'est_actuelle' => 'boolean'
        ]);

        // Validation supplémentaire pour vérifier le format des années
        $annees = explode('-', $request->annee);
        if (count($annees) !== 2 || $annees[1] <= $annees[0]) {
            return back()->withErrors(['annee' => 'L\'année de fin doit être supérieure à l\'année de début']);
        }

        // Si on marque cette année comme actuelle, désactiver les autres années actives
        if ($request->est_actuelle) {
            AnneeAcademique::where('est_actuelle', true)->update(['est_actuelle' => false]);
        }

        // Création de la nouvelle année académique
        AnneeAcademique::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique créée avec succès.');
    }

    /**
     * Affiche les détails d'une année académique spécifique
     *
     * @param AnneeAcademique $anneeAcademique L'année académique à afficher
     * @return \Illuminate\View\View
     */
    public function show(AnneeAcademique $anneeAcademique)
    {
        // Charge le nombre d'inscriptions pour l'année
        $anneeAcademique->loadCount('inscriptions');

        // Pagine les inscriptions (20 par page) avec les relations filière et niveau
        $inscriptionsPaginated = $anneeAcademique->inscriptions()->with(['filiere', 'niveau'])->paginate(20);

        // Groupe les inscriptions par filière et niveau pour l'affichage dans la vue
        $inscriptionsGroupees = $inscriptionsPaginated->getCollection()->groupBy(function($inscription) {
            return $inscription->filiere->nom . '|' . $inscription->niveau->nom;
        });

        // Retourne la vue avec les données paginées et groupées
        return view('annee-academiques.show', compact('anneeAcademique', 'inscriptionsGroupees', 'inscriptionsPaginated'));
    }

    /**
     * Affiche le formulaire d'édition d'une année académique
     *
     * @param AnneeAcademique $anneeAcademique L'année académique à éditer
     * @return \Illuminate\View\View
     */
    public function edit(AnneeAcademique $anneeAcademique)
    {
        // Charge le nombre d'inscriptions pour l'année
        $anneeAcademique->loadCount('inscriptions');

        // Retourne la vue d'édition
        return view('annee-academiques.edit', compact('anneeAcademique'));
    }

    /**
     * Met à jour une année académique existante
     *
     * @param Request $request Les données du formulaire
     * @param AnneeAcademique $anneeAcademique L'année académique à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, AnneeAcademique $anneeAcademique)
    {
        // Validation des données avec exclusion de l'année actuelle pour l'unicité
        $request->validate([
            'annee' => 'required|max:9|regex:/^\d{4}-\d{4}$/|unique:annee_academiques,annee,' . $anneeAcademique->id,
            'est_actuelle' => 'boolean'
        ]);

        // Validation supplémentaire pour vérifier le format des années
        $annees = explode('-', $request->annee);
        if (count($annees) !== 2 || $annees[1] <= $annees[0]) {
            return back()->withErrors(['annee' => 'L\'année de fin doit être supérieure à l\'année de début']);
        }

        // Si on marque cette année comme actuelle, désactiver les autres années actives
        if ($request->est_actuelle) {
            AnneeAcademique::where('est_actuelle', true)
                ->where('id', '!=', $anneeAcademique->id)
                ->update(['est_actuelle' => false]);
        }

        // Mise à jour de l'année académique
        $anneeAcademique->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique modifiée avec succès.');
    }

    /**
     * Supprime une année académique
     *
     * @param AnneeAcademique $anneeAcademique L'année académique à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(AnneeAcademique $anneeAcademique)
    {
        // Vérifier si l'année est utilisée dans des inscriptions
        if ($anneeAcademique->inscriptions()->count() > 0) {
            return redirect()->route('annee-academiques.index')
                ->with('error', 'Impossible de supprimer cette année académique car elle est utilisée dans des inscriptions.');
        }

        // Suppression de l'année académique
        $anneeAcademique->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('annee-academiques.index')
            ->with('success', 'Année académique supprimée avec succès.');
    }
}
