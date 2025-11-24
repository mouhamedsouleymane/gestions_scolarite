<?php

namespace App\Http\Controllers;

use App\Models\Enseignant;
use App\Models\Matiere;
use App\Models\Semestre;
use App\Models\Niveau;
use Illuminate\Http\Request;
use App\Models\EmploiDuTemps;
use App\Models\Inscription;
use App\Models\Note;
use Illuminate\Support\Facades\Auth;

class EnseignantController extends Controller
{
    public function index(Request $request)
    {
        $query = Enseignant::with([
            'matiere:id,nom,filiere_id',
            'matiere.filiere:id,nom',
            'semestre:id,nom',
            'niveau:id,nom'
        ])->select(['id', 'nom', 'prenom', 'email', 'specialite', 'matiere_id', 'semestre_id', 'niveau_id']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('specialite', 'like', "%{$search}%")
                  ->orWhereHas('matiere', function($mq) use ($search) {
                      $mq->where('nom', 'like', "%{$search}%");
                  });
            });
        }

        $enseignants = $query->orderBy('niveau_id')
            ->orderBy('semestre_id')
            ->paginate(20)
            ->groupBy(function($enseignant) {
                return ($enseignant->matiere->filiere->nom ?? 'Sans filière') . ' - ' . ($enseignant->niveau->nom ?? 'Sans niveau') . ' - ' . ($enseignant->semestre->nom ?? 'Sans semestre');
            });

        return view('enseignants.index', compact('enseignants'));
    }

    public function create()
    {
        $matieres = Matiere::with(['filiere:id,nom', 'niveau:id,nom', 'semestre:id,nom'])
            ->select(['id', 'nom', 'filiere_id', 'niveau_id', 'semestre_id'])
            ->orderBy('nom')
            ->get();
        $semestres = Semestre::select(['id', 'nom'])->orderBy('nom')->get();
        $niveaux = Niveau::select(['id', 'nom'])->orderBy('nom')->get();

        return view('enseignants.create', compact('matieres', 'semestres', 'niveaux'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants,email',
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
            'matiere_id' => 'required|exists:matieres,id',
            'semestre_id' => 'required|exists:semestres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        Enseignant::create($request->all());

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant créé avec succès.');
    }

    public function show(Enseignant $enseignant)
    {
        return view('enseignants.show', compact('enseignant'));
    }

    public function edit(Enseignant $enseignant)
    {
        $enseignant->load(['matiere:id,nom', 'semestre:id,nom', 'niveau:id,nom']);
        $matieres = Matiere::with(['filiere:id,nom', 'niveau:id,nom', 'semestre:id,nom'])
            ->select(['id', 'nom', 'filiere_id', 'niveau_id', 'semestre_id'])
            ->orderBy('nom')
            ->get();
        $semestres = Semestre::select(['id', 'nom'])->orderBy('nom')->get();
        $niveaux = Niveau::select(['id', 'nom'])->orderBy('nom')->get();

        return view('enseignants.edit', compact('enseignant', 'matieres', 'semestres', 'niveaux'));
    }

    public function update(Request $request, Enseignant $enseignant)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:enseignants,email,' . $enseignant->id,
            'telephone' => 'nullable|string|max:20',
            'specialite' => 'nullable|string|max:255',
            'matiere_id' => 'required|exists:matieres,id',
            'semestre_id' => 'required|exists:semestres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        $enseignant->update($request->all());

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant modifié avec succès.');
    }

    public function destroy(Enseignant $enseignant)
    {
        $enseignant->delete();

        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant supprimé avec succès.');
    }

    /**
     * Dashboard pour l'enseignant connecté
     */
    public function dashboard()
    {
        $user = Auth::user();
        $enseignant = Enseignant::where('email', $user->email)->first();

        if (!$enseignant) {
            return view('enseignants.dashboard', ['notFound' => true]);
        }

        // Emplois du temps pour l'enseignant (année actuelle)
        $emplois = EmploiDuTemps::with(['matiere', 'salle', 'semestre', 'filiere', 'niveau'])
            ->where('enseignant_id', $enseignant->id)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();

        // Classes (filiere/niveau) assignées via la matière/enseignant
        $classes = collect();
        if ($enseignant->matiere) {
            $classes->push([ 'filiere' => $enseignant->matiere->filiere?->nom, 'niveau' => $enseignant->matiere->niveau?->nom ]);
        }

        // Nombre d'étudiants dans les classes de l'enseignant (année actuelle)
        $studentsCount = 0;
        if ($enseignant->matiere) {
            $studentsCount = Inscription::where('filiere_id', $enseignant->matiere->filiere_id)
                ->where('niveau_id', $enseignant->matiere->niveau_id)
                ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
                ->count();
        }

        // Tâches : notes à saisir pour la matière de l'enseignant (moyenne manquante)
        $pendingNotes = 0;
        if ($enseignant->matiere) {
            $pendingNotes = Note::where('matiere_id', $enseignant->matiere->id)
                ->whereNull('moyenne')
                ->count();
        }

        // Nombre de séances dans le cahier de texte
        $seancesCount = \App\Models\CahierDeTexte::where('enseignant_id', $enseignant->id)->count();

        // Nombre de tâches en cours
        $tachesCount = \App\Models\Tache::where('enseignant_id', $enseignant->id)->where('termine', false)->count();

        return view('enseignants.dashboard', compact('enseignant', 'emplois', 'classes', 'studentsCount', 'pendingNotes', 'seancesCount', 'tachesCount'));
    }
}
