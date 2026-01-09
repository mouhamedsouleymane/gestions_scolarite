<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    /**
     * Affiche la liste de toutes les filières
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère toutes les filières triées par date de création (plus récentes en premier)
        $filieres = Filiere::latest()->get();
        return view('filieres.index', compact('filieres'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle filière
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('filieres.create');
    }

    /**
     * Enregistre une nouvelle filière en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données : nom requis, unique et maximum 100 caractères
        $request->validate([
            'nom' => 'required|unique:filieres|max:100'
        ]);

        // Création de la nouvelle filière
        Filiere::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('filieres.index')
            ->with('success', 'Filière créée avec succès.');
    }

    /**
     * Affiche les détails d'une filière spécifique
     *
     * @param Filiere $filiere La filière à afficher
     * @return \Illuminate\View\View
     */
    public function show(Filiere $filiere)
    {
        return view('filieres.show', compact('filiere'));
    }

    /**
     * Affiche le formulaire d'édition d'une filière
     *
     * @param Filiere $filiere La filière à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Filiere $filiere)
    {
        return view('filieres.edit', compact('filiere'));
    }

    /**
     * Met à jour une filière existante
     *
     * @param Request $request Les données du formulaire
     * @param Filiere $filiere La filière à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Filiere $filiere)
    {
        // Validation avec exclusion de la filière actuelle pour l'unicité
        $request->validate([
            'nom' => 'required|max:100|unique:filieres,nom,' . $filiere->id
        ]);

        // Mise à jour de la filière
        $filiere->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('filieres.index')
            ->with('success', 'Filière modifiée avec succès.');
    }

    /**
     * Supprime une filière de la base de données
     *
     * @param Filiere $filiere La filière à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Filiere $filiere)
    {
        // Vérifier si la filière est utilisée dans des inscriptions ou matières
        if ($filiere->inscriptions()->count() > 0 || $filiere->matieres()->count() > 0) {
            return redirect()->route('filieres.index')
                ->with('error', 'Impossible de supprimer cette filière car elle est utilisée.');
        }

        // Suppression de la filière
        $filiere->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('filieres.index')
            ->with('success', 'Filière supprimée avec succès.');
    }
}