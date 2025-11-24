<?php

namespace App\Http\Controllers;

use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TacheController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $enseignant = $user->enseignant ?? null;
        if (!$enseignant) abort(403);

        $taches = Tache::where('enseignant_id', $enseignant->id)->orderBy('date_echeance')->paginate(20);
        return view('enseignants.taches.index', compact('taches'));
    }

    public function create()
    {
        return view('enseignants.taches.create');
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $enseignant = $user->enseignant ?? null;
        if (!$enseignant) abort(403);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_echeance' => 'nullable|date'
        ]);

        $data['enseignant_id'] = $enseignant->id;

        Tache::create($data);

        return redirect()->route('enseignants.taches.index')->with('success', 'Tâche créée.');
    }

    public function edit(Tache $tache)
    {
        $this->authorize('update', $tache);
        return view('enseignants.taches.edit', compact('tache'));
    }

    public function update(Request $request, Tache $tache)
    {
        $this->authorize('update', $tache);

        $data = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date_echeance' => 'nullable|date',
            'termine' => 'sometimes|boolean'
        ]);

        $tache->update($data);

        return redirect()->route('enseignants.taches.index')->with('success', 'Tâche mise à jour.');
    }

    public function destroy(Tache $tache)
    {
        $this->authorize('delete', $tache);
        $tache->delete();
        return back()->with('success', 'Tâche supprimée.');
    }
}
