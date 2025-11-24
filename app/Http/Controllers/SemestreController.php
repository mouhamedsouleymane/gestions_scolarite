<?php

namespace App\Http\Controllers;

use App\Models\Semestre;
use Illuminate\Http\Request;

class SemestreController extends Controller
{
    public function index()
    {
        $semestres = Semestre::orderBy('numero')->get();
        return view('semestres.index', compact('semestres'));
    }

    public function create()
    {
        return view('semestres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:50',
            'numero' => 'required|integer|unique:semestres|min:1|max:2'
        ]);

        Semestre::create($request->all());

        return redirect()->route('semestres.index')
            ->with('success', 'Semestre créé avec succès.');
    }

    public function show(Semestre $semestre)
    {
        return view('semestres.show', compact('semestre'));
    }

    public function edit(Semestre $semestre)
    {
        return view('semestres.edit', compact('semestre'));
    }

    public function update(Request $request, Semestre $semestre)
    {
        $request->validate([
            'nom' => 'required|max:50',
            'numero' => 'required|integer|min:1|max:2|unique:semestres,numero,' . $semestre->id
        ]);

        $semestre->update($request->all());

        return redirect()->route('semestres.index')
            ->with('success', 'Semestre modifié avec succès.');
    }

    public function destroy(Semestre $semestre)
    {
        // Vérifier si le semestre est utilisé
        if ($semestre->matieres()->count() > 0 || $semestre->bulletins()->count() > 0) {
            return redirect()->route('semestres.index')
                ->with('error', 'Impossible de supprimer ce semestre car il est utilisé.');
        }

        $semestre->delete();

        return redirect()->route('semestres.index')
            ->with('success', 'Semestre supprimé avec succès.');
    }
}