<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Http\Request;

class NiveauController extends Controller
{
    /**
     * Affiche la liste de tous les niveaux
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère tous les niveaux triés par date de création (plus récents en premier)
        $niveaux = Niveau::latest()->get();
        return view('niveaux.index', compact('niveaux'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau niveau
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('niveaux.create');
    }

    /**
     * Enregistre un nouveau niveau en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données : nom requis, unique et maximum 50 caractères
        $request->validate([
            'nom' => 'required|unique:niveaux|max:50'
        ]);

        // Création du nouveau niveau
        Niveau::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau créé avec succès.');
    }

    /**
     * Affiche les détails d'un niveau spécifique
     *
     * @param Niveau $niveau Le niveau à afficher
     * @return \Illuminate\View\View
     */
    public function show(Niveau $niveau)
    {
        return view('niveaux.show', compact('niveau'));
    }

    /**
     * Affiche le formulaire d'édition d'un niveau
     *
     * @param Niveau $niveau Le niveau à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Niveau $niveau)
    {
        return view('niveaux.edit', compact('niveau'));
    }

    /**
     * Met à jour un niveau existant
     *
     * @param Request $request Les données du formulaire
     * @param Niveau $niveau Le niveau à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Niveau $niveau)
    {
        // Validation avec exclusion du niveau actuel pour l'unicité
        $request->validate([
            'nom' => 'required|max:50|unique:niveaux,nom,' . $niveau->id
        ]);

        // Mise à jour du niveau
        $niveau->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau modifié avec succès.');
    }

    /**
     * Supprime un niveau de la base de données
     *
     * @param Niveau $niveau Le niveau à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Niveau $niveau)
    {
        // Vérifier si le niveau est utilisé dans des inscriptions ou matières
        if ($niveau->inscriptions()->count() > 0 || $niveau->matieres()->count() > 0) {
            return redirect()->route('niveaux.index')
                ->with('error', 'Impossible de supprimer ce niveau car il est utilisé.');
        }

        // Suppression du niveau
        $niveau->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau supprimé avec succès.');
    }
}