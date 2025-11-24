<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:salles.view')->only(['index', 'show']);
        $this->middleware('permission:salles.manage')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $salles = Salle::orderBy('nom')->paginate(15);
        return view('salles.index', compact('salles'));
    }

    public function create()
    {
        return view('salles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:150|unique:salles,nom',
            'type' => 'required|in:classe,amphi,labo',
            'capacite' => 'nullable|integer|min:1',
            'localisation' => 'nullable|string|max:255',
            'ressources' => 'nullable',
            'commentaires' => 'nullable|string',
        ]);
        if (is_string($data['ressources'] ?? null)) {
            // Accepter un JSON string de ressources
            $decoded = json_decode($data['ressources'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data['ressources'] = $decoded;
            } else {
                unset($data['ressources']);
            }
        }
        Salle::create($data);
        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès.');
    }

    public function show(Salle $salle)
    {
        return view('salles.show', compact('salle'));
    }

    public function edit(Salle $salle)
    {
        return view('salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:150|unique:salles,nom,' . $salle->id,
            'type' => 'required|in:classe,amphi,labo',
            'capacite' => 'nullable|integer|min:1',
            'localisation' => 'nullable|string|max:255',
            'ressources' => 'nullable',
            'commentaires' => 'nullable|string',
        ]);
        if (is_string($data['ressources'] ?? null)) {
            $decoded = json_decode($data['ressources'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data['ressources'] = $decoded;
            } else {
                unset($data['ressources']);
            }
        }
        $salle->update($data);
        return redirect()->route('salles.index')->with('success', 'Salle mise à jour.');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('salles.index')->with('success', 'Salle supprimée.');
    }
}
