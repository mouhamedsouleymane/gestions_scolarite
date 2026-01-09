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
    /**
     * Affiche la liste des inscriptions groupées par filière et niveau
     *
     * @param Request $request La requête contenant les filtres de recherche
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Construction de la requête avec optimisation des relations
        $query = Inscription::with(['filiere:id,nom', 'niveau:id,nom', 'anneeAcademique:id,annee'])
            ->select('id', 'matricule', 'nom', 'prenom', 'filiere_id', 'niveau_id', 'annee_academique_id', 'boursier')
            ->whereHas('anneeAcademique', function($q) {
                $q->where('est_actuelle', true); // Filtrer par année académique actuelle
            });

        // Application du filtre de recherche sur matricule, nom et prénom
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('matricule', 'like', "%{$search}%")
                  ->orWhere('nom', 'like', "%{$search}%")
                  ->orWhere('prenom', 'like', "%{$search}%");
            });
        }

        // Tri par filière puis niveau et pagination (50 par page)
        $inscriptions = $query->orderBy('filiere_id')
            ->orderBy('niveau_id')
            ->paginate(50);

        // Groupement des inscriptions par filière-niveau pour l'affichage
        $inscriptionsGroupees = $inscriptions->getCollection()->groupBy(function($inscription) {
            return $inscription->filiere->nom . '|' . $inscription->niveau->nom;
        });

        return view('inscriptions.index', compact('inscriptionsGroupees', 'inscriptions'));
    }

    /**
     * Affiche le formulaire de création d'une nouvelle inscription
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupération des données pour les listes déroulantes
        $anneeAcademiques = AnneeAcademique::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        return view('inscriptions.create', compact('anneeAcademiques', 'filieres', 'niveaux'));
    }

    /**
     * Enregistre une nouvelle inscription en base de données
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation complète des données d'inscription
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

        // Création de la nouvelle inscription avec conversion des booléens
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

        // Redirection vers la liste avec message de succès
        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription créée avec succès.');
    }

    /**
     * Affiche les détails d'une inscription avec statistiques des notes par semestre
     *
     * @param Inscription $inscription L'inscription à afficher
     * @return \Illuminate\View\View
     */
    public function show(Inscription $inscription)
    {
        // Chargement optimisé des relations nécessaires
        $inscription->load(['filiere:id,nom', 'niveau:id,nom', 'anneeAcademique:id,annee', 'notes:id,inscription_id,matiere_id,semestre_id,moyenne,coefficient,statut', 'notes.matiere:id,nom', 'notes.semestre:id,nom']);

        $semestres = Semestre::select('id', 'nom')->get();

        // Optimisation : une seule requête pour compter les matières par semestre
        $matieresParSemestre = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->selectRaw('semestre_id, COUNT(*) as count')
            ->groupBy('semestre_id')
            ->pluck('count', 'semestre_id');

        // Optimisation : groupement des notes par semestre
        $notesParSemestre = $inscription->notes
            ->groupBy('semestre_id')
            ->map->count();

        // Calcul des statistiques pour chaque semestre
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

    /**
     * Affiche le formulaire d'édition d'une inscription
     *
     * @param Inscription $inscription L'inscription à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Inscription $inscription)
    {
        // Chargement des relations pour l'affichage
        $inscription->load(['filiere', 'niveau', 'anneeAcademique']);

        // Récupération des données pour les listes déroulantes
        $AnneeAcademiques = AnneeAcademique::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        // Récupération des matières liées à la filière et au niveau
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

    /**
     * Met à jour une inscription existante
     *
     * @param Request $request Les données du formulaire
     * @param Inscription $inscription L'inscription à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Inscription $inscription)
    {
        // Validation avec exclusion de l'inscription actuelle pour l'unicité du matricule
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

        // Mise à jour de l'inscription avec conversion des booléens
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

        // Redirection vers les détails avec message de succès
        return redirect()->route('inscriptions.show', $inscription)
            ->with('success', 'Inscription mise à jour avec succès.');
    }

    /**
     * Supprime une inscription de la base de données
     *
     * @param Inscription $inscription L'inscription à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Inscription $inscription)
    {
        // Suppression de l'inscription (les notes liées seront supprimées par cascade)
        $inscription->delete();

        // Redirection vers la liste avec message de succès
        return redirect()->route('inscriptions.index')
            ->with('success', 'Inscription supprimée avec succès.');
    }
}