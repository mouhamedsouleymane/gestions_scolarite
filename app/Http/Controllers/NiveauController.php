<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use Illuminate\Http\Request;

class NiveauController extends Controller
{
    public function index()
    {
        $niveaux = Niveau::latest()->get();
        return view('niveaux.index', compact('niveaux'));
    }

    public function create()
    {
        return view('niveaux.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|unique:niveaux|max:50'
        ]);

        Niveau::create($request->all());

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau créé avec succès.');
    }

    public function show(Niveau $niveau)
    {
        return view('niveaux.show', compact('niveau'));
    }

    public function edit(Niveau $niveau)
    {
        return view('niveaux.edit', compact('niveau'));
    }

    public function update(Request $request, Niveau $niveau)
    {
        $request->validate([
            'nom' => 'required|max:50|unique:niveaux,nom,' . $niveau->id
        ]);

        $niveau->update($request->all());

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau modifié avec succès.');
    }

    public function destroy(Niveau $niveau)
    {
        // Vérifier si le niveau est utilisé
        if ($niveau->inscriptions()->count() > 0 || $niveau->matieres()->count() > 0) {
            return redirect()->route('niveaux.index')
                ->with('error', 'Impossible de supprimer ce niveau car il est utilisé.');
        }

        $niveau->delete();

        return redirect()->route('niveaux.index')
            ->with('success', 'Niveau supprimé avec succès.');
    }
}