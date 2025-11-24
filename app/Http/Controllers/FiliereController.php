<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;

class FiliereController extends Controller
{
    public function index()
    {
        $filieres = Filiere::latest()->get();
        return view('filieres.index', compact('filieres'));
    }

    public function create()
    {
        return view('filieres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|unique:filieres|max:100'
        ]);

        Filiere::create($request->all());

        return redirect()->route('filieres.index')
            ->with('success', 'Filière créée avec succès.');
    }

    public function show(Filiere $filiere)
    {
        return view('filieres.show', compact('filiere'));
    }

    public function edit(Filiere $filiere)
    {
        return view('filieres.edit', compact('filiere'));
    }

    public function update(Request $request, Filiere $filiere)
    {
        $request->validate([
            'nom' => 'required|max:100|unique:filieres,nom,' . $filiere->id
        ]);

        $filiere->update($request->all());

        return redirect()->route('filieres.index')
            ->with('success', 'Filière modifiée avec succès.');
    }

    public function destroy(Filiere $filiere)
    {
        // Vérifier si la filière est utilisée
        if ($filiere->inscriptions()->count() > 0 || $filiere->matieres()->count() > 0) {
            return redirect()->route('filieres.index')
                ->with('error', 'Impossible de supprimer cette filière car elle est utilisée.');
        }

        $filiere->delete();

        return redirect()->route('filieres.index')
            ->with('success', 'Filière supprimée avec succès.');
    }
}