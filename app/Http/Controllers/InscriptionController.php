<?php
// app/Http\Controllers/InscriptionController.php
namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Matiere;
use App\Models\Semestre;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function index(Request $request)
    {
        $query = Inscription::with(['filiere:id,nom', 'niveau:id,nom', 'anneeAcademique:id,annee'])
            ->select('id', 'matricule', 'nom', 'prenom', 'filiere_id', 'niveau_id', 'annee_academique_id', 'boursier')
            ->whereHas('anneeAcademique', function($q) {
                $q->where('est_actuelle', true);
            });

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('matricule', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        $inscriptions = $query->orderBy('filiere_id')
            ->orderBy('niveau_id')
            ->paginate(50);

        $inscriptionsGroupees = $inscriptions->getCollection()->groupBy(function($inscription) {
            return $inscription->filiere->nom . '|' . $inscription->niveau->nom;
        });

        return view('inscriptions.index', compact('inscriptionsGroupees', 'inscriptions'));
    }

    public function create()
    {
        $anneeAcademiques = AnneeAcademique::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        return view('inscriptions.create', compact('anneeAcademiques', 'filieres', 'niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricule' => 'required|string|max:50|unique:inscriptions',
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:100',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'telephone_parent' => 'required|string|max:20',
            'handicap' => 'boolean',
            'boursier' => 'boolean',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
        ]);

        Inscription::create([
            'matricule' => $request->matricule,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_naissance' => $request->date_naissance,
            'lieu_naissance' => $request->lieu_naissance,
            'filiere_id' => $request->filiere_id,
            'niveau_id' => $request->niveau_id,
            'telephone_parent' => $request->telephone_parent,
            'handicap' => $request->boolean('handicap'),
            'boursier' => $request->boolean('boursier'),
            'annee_academique_id' => $request->annee_academique_id,
        ]);

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    public function show(Inscription $inscription)
    {
        $inscription->load(['filiere:id,nom', 'niveau:id,nom', 'anneeAcademique:id,annee', 'notes:id,inscription_id,matiere_id,semestre_id,moyenne,coefficient,statut', 'notes.matiere:id,nom', 'notes.semestre:id,nom']);

        $semestres = Semestre::select('id', 'nom')->get();

        // Optimiser avec une seule requête pour les matières
        $matieresParSemestre = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->selectRaw('semestre_id, COUNT(*) as count')
            ->groupBy('semestre_id')
            ->pluck('count', 'semestre_id');

        // Optimiser avec une seule requête pour les notes
        $notesParSemestre = $inscription->notes
            ->groupBy('semestre_id')
            ->map->count();

        $donneesSemestres = $semestres->map(function($semestre) use ($matieresParSemestre, $notesParSemestre) {
            $matieresCount = $matieresParSemestre[$semestre->id] ?? 0;
            $notesCount = $notesParSemestre[$semestre->id] ?? 0;
            
            return [
                'semestre' => $semestre,
                'matieres_count' => $matieresCount,
                'notes_count' => $notesCount,
                'complet' => $notesCount === $matieresCount && $matieresCount > 0
            ];
        });

        return view('inscriptions.show', compact('inscription', 'donneesSemestres', 'semestres'));
    }

    public function edit(Inscription $inscription)
    {
        // ✅ CORRECTION : Charger les relations au singulier
        $inscription->load(['filiere', 'niveau', 'anneeAcademique']);

        $AnneeAcademiques = AnneeAcademique::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        // ✅ CORRECTION : Récupérer les matières via une requête directe
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->get();
        $annees = AnneeAcademique::all();
        return view('inscriptions.edit', compact(
            'inscription',
            'annees',
            'filieres',
            'niveaux',
            'matieres'
        ));
    }

    public function update(Request $request, Inscription $inscription)
    {
        $request->validate([
            'matricule' => 'required|string|max:50|unique:inscriptions,matricule,' . $inscription->id,
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:100',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'telephone_parent' => 'required|string|max:20',
            'handicap' => 'boolean',
            'boursier' => 'boolean',
            'annee_academique_id' => 'required|exists:annee_academiques,id',
        ]);

        $inscription->update([
            'matricule' => $request->matricule,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'date_naissance' => $request->date_naissance,
            'lieu_naissance' => $request->lieu_naissance,
            'filiere_id' => $request->filiere_id,
            'niveau_id' => $request->niveau_id,
            'telephone_parent' => $request->telephone_parent,
            'handicap' => $request->boolean('handicap'),
            'boursier' => $request->boolean('boursier'),
            'annee_academique_id' => $request->annee_academique_id,
        ]);

        return redirect()->route('inscriptions.show', $inscription)
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();

        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }
}