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
    /**
     * Affiche la liste des enseignants avec recherche et groupement
     *
     * @param Request $request La requête contenant les filtres de recherche
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Construction de la requête avec optimisation des relations
        $query = Enseignant::with([
            'matiere:id,nom,filiere_id',
            'matiere.filiere:id,nom',
            'semestre:id,nom',
            'niveau:id,nom'
        ])->select(['id', 'nom', 'prenom', 'email', 'specialite', 'matiere_id', 'semestre_id', 'niveau_id']);

        // Application du filtre de recherche multi-critères
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('prenom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('specialite', 'like', "%{$search}%")
                    ->orWhereHas('matiere', function ($mq) use ($search) {
                        $mq->where('nom', 'like', "%{$search}%");
                    });
            });
        }

        // Tri et groupement par filière-niveau-semestre
        $enseignants = $query->orderBy('niveau_id')
            ->orderBy('semestre_id')
            ->get()
            ->groupBy(function ($enseignant) {
                return ($enseignant->matiere->filiere->nom ?? 'Sans filière') . ' - ' . ($enseignant->niveau->nom ?? 'Sans niveau') . ' - ' . ($enseignant->semestre->nom ?? 'Sans semestre');
            });

        return view('enseignants.index', compact('enseignants'));
    }

    /**
     * Affiche le formulaire de création d'un nouvel enseignant
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupération des données pour les listes déroulantes
        $matieres = Matiere::with(['filiere:id,nom', 'niveau:id,nom', 'semestre:id,nom'])
            ->select(['id', 'nom', 'filiere_id', 'niveau_id', 'semestre_id'])
            ->orderBy('nom')
            ->get();
        $semestres = Semestre::select(['id', 'nom'])->orderBy('nom')->get();
        $niveaux = Niveau::select(['id', 'nom'])->orderBy('nom')->get();

        return view('enseignants.create', compact('matieres', 'semestres', 'niveaux'));
    }

    /**
     * Enregistre un nouvel enseignant en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation complète des données de l'enseignant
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

        // Création du nouvel enseignant
        Enseignant::create($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant créé avec succès.');
    }

    /**
     * Affiche les détails d'un enseignant spécifique
     *
     * @param Enseignant $enseignant L'enseignant à afficher
     * @return \Illuminate\View\View
     */
    public function show(Enseignant $enseignant)
    {
        return view('enseignants.show', compact('enseignant'));
    }

    /**
     * Affiche le formulaire d'édition d'un enseignant
     *
     * @param Enseignant $enseignant L'enseignant à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Enseignant $enseignant)
    {
        // Chargement des relations pour l'affichage
        $enseignant->load(['matiere:id,nom', 'semestre:id,nom', 'niveau:id,nom']);

        // Récupération des données pour les listes déroulantes
        $matieres = Matiere::with(['filiere:id,nom', 'niveau:id,nom', 'semestre:id,nom'])
            ->select(['id', 'nom', 'filiere_id', 'niveau_id', 'semestre_id'])
            ->orderBy('nom')
            ->get();
        $semestres = Semestre::select(['id', 'nom'])->orderBy('nom')->get();
        $niveaux = Niveau::select(['id', 'nom'])->orderBy('nom')->get();

        return view('enseignants.edit', compact('enseignant', 'matieres', 'semestres', 'niveaux'));
    }

    /**
     * Met à jour un enseignant existant
     *
     * @param Request $request Les données du formulaire
     * @param Enseignant $enseignant L'enseignant à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Enseignant $enseignant)
    {
        // Validation avec exclusion de l'enseignant actuel pour l'unicité de l'email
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

        // Mise à jour de l'enseignant
        $enseignant->update($request->all());

        // Redirection vers la liste avec message de succès
        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant modifié avec succès.');
    }

    /**
     * Supprime un enseignant de la base de données
     *
     * @param Enseignant $enseignant L'enseignant à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Enseignant $enseignant)
    {
        // Suppression de l'enseignant
        $enseignant->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('enseignants.index')
            ->with('success', 'Enseignant supprimé avec succès.');
    }

    /**
     * Tableau de bord personnalisé pour l'enseignant connecté
     *
     * @return \Illuminate\View\View
     */
    public function dashboard()
    {
        $user = Auth::user();
        $enseignant = Enseignant::where('email', $user->email)->firstOrFail();

        $emplois = EmploiDuTemps::with(['matiere', 'salle', 'semestre', 'filiere', 'niveau'])
            ->where('enseignant_id', $enseignant->id)
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();

        $classes = collect();
        if ($enseignant->matiere) {
            $classes->push([
                'filiere' => data_get($enseignant->matiere, 'filiere.nom'),
                'niveau' => data_get($enseignant->matiere, 'niveau.nom')
            ]);
        }

        $studentsCount = 0;
        if ($enseignant->matiere) {
            $studentsCount = Inscription::where('filiere_id', $enseignant->matiere->filiere_id)
                ->where('niveau_id', $enseignant->matiere->niveau_id)
                ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
                ->count();
        }

        $pendingNotes = 0;
        if ($enseignant->matiere) {
            $pendingNotes = Note::where('matiere_id', $enseignant->matiere->id)
                ->whereNull('moyenne')
                ->count();
        }

        $seancesCount = \App\Models\CahierDeTexte::where('enseignant_id', $enseignant->id)->count();
        $tachesCount = \App\Models\Tache::where('enseignant_id', $enseignant->id)->where('termine', false)->count();

        return view('enseignants.dashboard', compact('enseignant', 'emplois', 'classes', 'studentsCount', 'pendingNotes', 'seancesCount', 'tachesCount'));
    }
}
