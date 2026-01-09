<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TacheController extends Controller
{
    /**
     * Affiche la liste des tâches de l'enseignant connecté
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Vérification que l'utilisateur est un enseignant
        $user = Auth::user();
        $enseignant = $user->enseignant ?? null;
        if (!$enseignant) abort(403);

        // Récupère les tâches de l'enseignant triées par date d'échéance
        $taches = Tache::where('enseignant_id', $enseignant->id)->orderBy('date_echeance')->paginate(20);
        return view('enseignants.taches.index', compact('taches'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle tâche
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('enseignants.taches.create');
    }

    /**
     * Enregistre une nouvelle tâche pour l'enseignant connecté
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Vérification que l'utilisateur est un enseignant
        $user = Auth::user();
        $enseignant = $user->enseignant ?? null;
        if (!$enseignant) abort(403);

        // Validation des données de la tâche
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_echeance' => 'nullable|date'
        ]);

        // Attribution automatique de l'enseignant connecté
        $data['enseignant_id'] = $enseignant->id;

        // Création de la tâche
        Tache::create($data);

        return redirect()->route('enseignants.taches.index')->with('success', 'Tâche créée.');
    }

    /**
     * Affiche le formulaire d'édition d'une tâche
     *
     * @param Tache $tache La tâche à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Tache $tache)
    {
        // Vérification des autorisations via la politique
        $this->authorize('update', $tache);
        return view('enseignants.taches.edit', compact('tache'));
    }

    /**
     * Met à jour une tâche existante
     *
     * @param Request $request Les données du formulaire
     * @param Tache $tache La tâche à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Tache $tache)
    {
        // Vérification des autorisations via la politique
        $this->authorize('update', $tache);

        // Validation des données avec possibilité de marquer comme terminée
        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_echeance' => 'nullable|date',
            'termine' => 'sometimes|boolean'
        ]);

        // Mise à jour de la tâche
        $tache->update($data);

        return redirect()->route('enseignants.taches.index')->with('success', 'Tâche mise à jour.');
    }

    /**
     * Supprime une tâche de la base de données
     *
     * @param Tache $tache La tâche à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Tache $tache)
    {
        // Vérification des autorisations via la politique
        $this->authorize('delete', $tache);
        
        // Suppression de la tâche
        $tache->delete();
        return back()->with('success', 'Tâche supprimée.');
    }
}
