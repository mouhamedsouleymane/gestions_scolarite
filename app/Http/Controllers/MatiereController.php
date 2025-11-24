<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Semestre;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    public function index()
    {
        $matieres = Matiere::with(['filiere', 'niveau', 'semestre', 'enseignant'])
            ->orderBy('filiere_id')
            ->orderBy('niveau_id')
            ->orderBy('semestre_id')
            ->get()
            ->groupBy(function($matiere) {
                return ($matiere->filiere->nom ?? 'Sans filière') . ' - ' . ($matiere->niveau->nom ?? 'Sans niveau');
            });
        
        return view('matieres.index', compact('matieres'));
    }

    public function create()
    {
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('matieres.create', compact('filieres', 'niveaux', 'semestres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|max:100',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        // Vérifier si la matière existe déjà pour cette combinaison
        $exists = Matiere::where('nom', $request->nom)
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('semestre_id', $request->semestre_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Cette matière existe déjà pour cette filière, niveau et semestre.');
        }

        Matiere::create($request->all());

        return redirect()->route('matieres.index')
            ->with('success', 'Matière créée avec succès.');
    }

    public function show(Matiere $matiere)
    {
        return view('matieres.show', compact('matiere'));
    }

    public function edit(Matiere $matiere)
    {
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('matieres.edit', compact('matiere', 'filieres', 'niveaux', 'semestres'));
    }

    public function update(Request $request, Matiere $matiere)
    {
        $request->validate([
            'nom' => 'required|max:100',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        // Vérifier si la matière existe déjà pour cette combinaison (exclure l'actuelle)
        $exists = Matiere::where('nom', $request->nom)
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('semestre_id', $request->semestre_id)
            ->where('id', '!=', $matiere->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Cette matière existe déjà pour cette filière, niveau et semestre.');
        }

        $matiere->update($request->all());

        return redirect()->route('matieres.index')
            ->with('success', 'Matière modifiée avec succès.');
    }

    public function destroy(Matiere $matiere)
    {
        // Vérifier si la matière est utilisée dans des bulletins
        // (Cette vérification dépendra de votre implémentation des bulletins)

        $matiere->delete();

        return redirect()->route('matieres.index')
            ->with('success', 'Matière supprimée avec succès.');
    }
}