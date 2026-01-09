<?php

namespace App\Http\Controllers;

use App\Models\Matiere;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Semestre;
use Illuminate\Http\Request;

class MatiereController extends Controller
{
    /**
     * Affiche la liste de toutes les matières groupées par filière et niveau
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $query = Matiere::with(['filiere', 'niveau', 'semestre', 'enseignant']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhereHas('filiere', function($fq) use ($search) {
                      $fq->where('nom', 'like', "%{$search}%");
                  })
                  ->orWhereHas('niveau', function($nq) use ($search) {
                      $nq->where('nom', 'like', "%{$search}%");
                  })
                  ->orWhereHas('enseignant', function($eq) use ($search) {
                      $eq->where('nom', 'like', "%{$search}%")
                         ->orWhere('prenom', 'like', "%{$search}%");
                  });
            });
        }

        $matieres = $query->orderBy('filiere_id')
            ->orderBy('niveau_id')
            ->orderBy('semestre_id')
            ->get()
            ->groupBy(function($matiere) {
                return ($matiere->filiere->nom ?? 'Sans filière') . ' - ' . ($matiere->niveau->nom ?? 'Sans niveau');
            });
        
        return view('matieres.index', compact('matieres'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle matière
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupère toutes les filières, niveaux et semestres pour les listes déroulantes
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('matieres.create', compact('filieres', 'niveaux', 'semestres'));
    }

    /**
     * Enregistre une nouvelle matière en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|max:100',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        // Vérifier si la matière existe déjà pour cette combinaison filière-niveau-semestre
        $exists = Matiere::where('nom', $request->nom)
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('semestre_id', $request->semestre_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Cette matière existe déjà pour cette filière, niveau et semestre.');
        }

        // Création de la nouvelle matière
        Matiere::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('matieres.index')
            ->with('success', 'Matière créée avec succès.');
    }

    /**
     * Affiche les détails d'une matière spécifique
     *
     * @param Matiere $matiere La matière à afficher
     * @return \Illuminate\View\View
     */
    public function show(Matiere $matiere)
    {
        return view('matieres.show', compact('matiere'));
    }

    /**
     * Affiche le formulaire d'édition d'une matière
     *
     * @param Matiere $matiere La matière à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Matiere $matiere)
    {
        // Récupère toutes les filières, niveaux et semestres pour les listes déroulantes
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('matieres.edit', compact('matiere', 'filieres', 'niveaux', 'semestres'));
    }

    /**
     * Met à jour une matière existante
     *
     * @param Request $request Les données du formulaire
     * @param Matiere $matiere La matière à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Matiere $matiere)
    {
        // Validation des données du formulaire
        $request->validate([
            'nom' => 'required|max:100',
            'coefficient' => 'required|numeric|min:0.5|max:10',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        // Vérifier si la matière existe déjà pour cette combinaison (exclure la matière actuelle)
        $exists = Matiere::where('nom', $request->nom)
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('semestre_id', $request->semestre_id)
            ->where('id', '!=', $matiere->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Cette matière existe déjà pour cette filière, niveau et semestre.');
        }

        // Mise à jour de la matière
        $matiere->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('matieres.index')
            ->with('success', 'Matière modifiée avec succès.');
    }

    /**
     * Supprime une matière de la base de données
     *
     * @param Matiere $matiere La matière à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Matiere $matiere)
    {
        // Vérifier si la matière est utilisée dans des notes ou bulletins
        // (Cette vérification dépendra de votre implémentation des bulletins)

        // Suppression de la matière
        $matiere->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('matieres.index')
            ->with('success', 'Matière supprimée avec succès.');
    }

    public function exportPdf(Request $request)
    {
        $filiereNiveau = $request->filiere_niveau;
        [$filiere, $niveau] = explode(' - ', $filiereNiveau);

        $matieres = Matiere::with(['filiere', 'niveau', 'semestre', 'enseignant'])
            ->whereHas('filiere', fn($q) => $q->where('nom', $filiere))
            ->whereHas('niveau', fn($q) => $q->where('nom', $niveau))
            ->orderBy('semestre_id')
            ->get();

        $pdf = \PDF::loadView('matieres.export-pdf', compact('matieres', 'filiereNiveau'));
        return $pdf->download('matieres_' . str_replace(' ', '_', $filiereNiveau) . '.pdf');
    }
}