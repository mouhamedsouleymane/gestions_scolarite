<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Applique les middlewares de permissions pour les salles
     */
    public function __construct()
    {
        $this->middleware('permission:salles.view')->only(['index', 'show']);
        $this->middleware('permission:salles.manage')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    /**
     * Affiche la liste des salles avec pagination
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère les salles triées par nom avec pagination (15 par page)
        $salles = Salle::orderBy('nom')->paginate(15);
        return view('salles.index', compact('salles'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle salle
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('salles.create');
    }

    /**
     * Enregistre une nouvelle salle en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données de la salle
        $data = $request->validate([
            'nom' => 'required|string|max:150|unique:salles,nom',
            'type' => 'required|in:classe,amphi,labo',
            'capacite' => 'nullable|integer|min:1',
            'localisation' => 'nullable|string|max:255',
            'ressources' => 'nullable',
            'commentaires' => 'nullable|string',
        ]);
        
        // Traitement des ressources si elles sont au format JSON string
        if (is_string($data['ressources'] ?? null)) {
            $decoded = json_decode($data['ressources'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data['ressources'] = $decoded;
            } else {
                unset($data['ressources']);
            }
        }
        
        // Création de la nouvelle salle
        Salle::create($data);
        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès.');
    }

    /**
     * Affiche les détails d'une salle spécifique
     *
     * @param Salle $salle La salle à afficher
     * @return \Illuminate\View\View
     */
    public function show(Salle $salle)
    {
        return view('salles.show', compact('salle'));
    }

    /**
     * Affiche le formulaire d'édition d'une salle
     *
     * @param Salle $salle La salle à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Salle $salle)
    {
        return view('salles.edit', compact('salle'));
    }

    /**
     * Met à jour une salle existante
     *
     * @param Request $request Les données du formulaire
     * @param Salle $salle La salle à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Salle $salle)
    {
        // Validation avec exclusion de la salle actuelle pour l'unicité du nom
        $data = $request->validate([
            'nom' => 'required|string|max:150|unique:salles,nom,' . $salle->id,
            'type' => 'required|in:classe,amphi,labo',
            'capacite' => 'nullable|integer|min:1',
            'localisation' => 'nullable|string|max:255',
            'ressources' => 'nullable',
            'commentaires' => 'nullable|string',
        ]);
        
        // Traitement des ressources JSON
        if (is_string($data['ressources'] ?? null)) {
            $decoded = json_decode($data['ressources'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data['ressources'] = $decoded;
            } else {
                unset($data['ressources']);
            }
        }
        
        // Mise à jour de la salle
        $salle->update($data);
        return redirect()->route('salles.index')->with('success', 'Salle mise à jour.');
    }

    /**
     * Supprime une salle de la base de données
     *
     * @param Salle $salle La salle à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Salle $salle)
    {
        // Suppression de la salle
        $salle->delete();
        return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
    }
}
