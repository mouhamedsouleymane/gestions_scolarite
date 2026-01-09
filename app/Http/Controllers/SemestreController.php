<?php

namespace App\Http\Controllers;

use App\Models\Semestre;
use Illuminate\Http\Request;

class SemestreController extends Controller
{
    /**
     * Affiche la liste de tous les semestres
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère tous les semestres triés par numéro (1er semestre, puis 2ème)
        $semestres = Semestre::orderBy('numero')->get();
        return view('semestres.index', compact('semestres'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau semestre
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('semestres.create');
    }

    /**
     * Enregistre un nouveau semestre en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation : nom requis (max 50 car.), numéro unique entre 1 et 2
        $request->validate([
            'nom' => 'required|max:50',
            'numero' => 'required|integer|unique:semestres|min:1|max:2'
        ]);

        // Création du nouveau semestre
        Semestre::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('semestres.index')
            ->with('success', 'Semestre créé avec succès.');
    }

    /**
     * Affiche les détails d'un semestre spécifique
     *
     * @param Semestre $semestre Le semestre à afficher
     * @return \Illuminate\View\View
     */
    public function show(Semestre $semestre)
    {
        return view('semestres.show', compact('semestre'));
    }

    /**
     * Affiche le formulaire d'édition d'un semestre
     *
     * @param Semestre $semestre Le semestre à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Semestre $semestre)
    {
        return view('semestres.edit', compact('semestre'));
    }

    /**
     * Met à jour un semestre existant
     *
     * @param Request $request Les données du formulaire
     * @param Semestre $semestre Le semestre à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Semestre $semestre)
    {
        // Validation avec exclusion du semestre actuel pour l'unicité du numéro
        $request->validate([
            'nom' => 'required|max:50',
            'numero' => 'required|integer|min:1|max:2|unique:semestres,numero,' . $semestre->id
        ]);

        // Mise à jour du semestre
        $semestre->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('semestres.index')
            ->with('success', 'Semestre modifié avec succès.');
    }

    /**
     * Supprime un semestre de la base de données
     *
     * @param Semestre $semestre Le semestre à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Semestre $semestre)
    {
        // Vérifier si le semestre est utilisé dans des matières ou bulletins
        if ($semestre->matieres()->count() > 0 || $semestre->bulletins()->count() > 0) {
            return redirect()->route('semestres.index')
                ->with('error', 'Impossible de supprimer ce semestre car il est utilisé.');
        }

        // Suppression du semestre
        $semestre->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('semestres.index')
            ->with('success', 'Semestre supprimé avec succès.');
    }
}