<?php
// app/Http\Controllers/NoteController.php
namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Semestre;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Bulletin;
use App\Models\AnneeAcademique;
use App\Services\BulletinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NoteController extends Controller
{
    protected $bulletinService;

    /**
     * Constructeur avec injection de dépendance du service Bulletin
     *
     * @param BulletinService $bulletinService Service de génération de bulletins
     */
    public function __construct(BulletinService $bulletinService)
    {
        $this->bulletinService = $bulletinService;
    }

    /**
     * Affiche la liste de toutes les notes avec filtres et groupement
     *
     * @param Request $request Les paramètres de filtrage
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Requête de base avec toutes les relations nécessaires
        $query = Note::with(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre', 'filiere', 'niveau']);

        // Applique les filtres par filière, niveau et semestre si spécifiés
        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->filiere_id);
        }

        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        if ($request->filled('semestre_id')) {
            $query->where('semestre_id', $request->semestre_id);
        }

        // Récupère les notes de l'année académique actuelle
        $notes = $query->whereHas('inscription.anneeAcademique', function($q) {
                $q->where('est_actuelle', true);
            })->orderBy('filiere_id')->orderBy('niveau_id')->orderBy('semestre_id')->get();

        // Regroupe les notes par filière, niveau, semestre et matière pour l'affichage
        $notesGroupees = $notes->groupBy(function($note) {
            return $note->filiere->nom . '|' . $note->niveau->nom . '|' . $note->semestre->nom . '|' . $note->matiere->nom;
        });

        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('notes.index', compact('notesGroupees', 'filieres', 'niveaux', 'semestres', 'notes'));
    }

    /**
     * Affiche le formulaire de création d'une note individuelle
     *
     * @param Request $request Les paramètres de pré-remplissage
     * @return \Illuminate\View\View
     */
    public function create(Request $request)
    {
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        // Filtre les matières selon la filière, niveau et semestre sélectionnés
        $matieres = collect();
        if ($request->filled(['filiere_id', 'niveau_id', 'semestre_id'])) {
            $matieres = Matiere::where('filiere_id', $request->filiere_id)
                ->where('niveau_id', $request->niveau_id)
                ->where('semestre_id', $request->semestre_id)
                ->get();
        }

        $inscriptions = null;
        $notesExistantes = collect();
        $matiereSelectionnee = null;
        $filiereSelectionnee = null;
        $niveauSelectionne = null;
        $semestreSelectionne = null;

        // Si tous les paramètres sont fournis, prépare les données pour la saisie groupée
        if ($request->filled(['filiere_id', 'niveau_id', 'semestre_id', 'matiere_id'])) {
            // Vérifie si les notes ont déjà été saisies pour cette matière
            $notesSaisies = Note::where('matiere_id', $request->matiere_id)
                ->where('semestre_id', $request->semestre_id)
                ->where('filiere_id', $request->filiere_id)
                ->where('niveau_id', $request->niveau_id)
                ->exists();

            if ($notesSaisies) {
                return redirect()->route('notes.create')
                    ->with('error', 'Les notes pour cette matière ont déjà été saisies.');
            }

            // Récupère les inscriptions de la filière et niveau pour l'année actuelle
            $inscriptions = Inscription::where('filiere_id', $request->filiere_id)
                ->where('niveau_id', $request->niveau_id)
                ->whereHas('anneeAcademique', function($q) {
                    $q->where('est_actuelle', true);
                })
                ->get();

            // Récupère les notes existantes pour cette matière et semestre
            $notesExistantes = Note::where('matiere_id', $request->matiere_id)
                ->where('semestre_id', $request->semestre_id)
                ->get()
                ->keyBy('inscription_id');

            $matiereSelectionnee = Matiere::find($request->matiere_id);
            $filiereSelectionnee = Filiere::find($request->filiere_id);
            $niveauSelectionne = Niveau::find($request->niveau_id);
            $semestreSelectionne = Semestre::find($request->semestre_id);
        }

        return view('notes.create', compact(
            'filieres',
            'niveaux',
            'semestres',
            'matieres',
            'inscriptions',
            'notesExistantes',
            'matiereSelectionnee',
            'filiereSelectionnee',
            'niveauSelectionne',
            'semestreSelectionne'
        ));
    }

    /**
     * Enregistrement groupé de notes pour une matière
     *
     * @param Request $request Les données des notes groupées
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeBulk(Request $request)
    {
        $request->validate([
            'matiere_id' => 'required|exists:matieres,id',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id',
            'notes' => 'required|array',
            'notes.*.inscription_id' => 'required|exists:inscriptions,id',
            'notes.*.note_evaluation' => 'nullable|numeric|min:0|max:20',
            'notes.*.note_examen' => 'nullable|numeric|min:0|max:20'
        ]);

        // Vérifie si les notes ont déjà été saisies pour éviter les doublons
        $notesSaisies = Note::where('matiere_id', $request->matiere_id)
            ->where('semestre_id', $request->semestre_id)
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->exists();

        if ($notesSaisies) {
            return redirect()->back()
                ->with('error', 'Les notes pour cette matière ont déjà été saisies.');
        }

        $matiere = Matiere::find($request->matiere_id);

        // Crée ou met à jour les notes pour chaque inscription
        foreach ($request->notes as $noteData) {
            if (!empty($noteData['note_evaluation']) || !empty($noteData['note_examen'])) {
                Note::updateOrCreate(
                    [
                        'inscription_id' => $noteData['inscription_id'],
                        'matiere_id' => $request->matiere_id,
                        'semestre_id' => $request->semestre_id
                    ],
                    [
                        'niveau_id' => $request->niveau_id,
                        'filiere_id' => $request->filiere_id,
                        'annee_academique_id' => Inscription::find($noteData['inscription_id'])->annee_academique_id,
                        'note_evaluation' => $noteData['note_evaluation'] ?? null,
                        'note_examen' => $noteData['note_examen'] ?? null,
                        'coefficient' => $matiere->coefficient
                    ]
                );
            }
        }

        return redirect()->route('notes.index')->with('success', 'Notes enregistrées avec succès.');
    }

    /**
     * Enregistrement d'une note individuelle
     *
     * @param Request $request Les données de la note
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'matiere_id' => 'required|exists:matieres,id',
            'semestre_id' => 'required|exists:semestres,id',
            'note' => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'appreciation' => 'nullable|string|max:500'
        ]);

        // Vérifie l'unicité de la note pour éviter les doublons
        $exists = Note::where('inscription_id', $request->inscription_id)
            ->where('matiere_id', $request->matiere_id)
            ->where('semestre_id', $request->semestre_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Une note existe déjà pour cette combinaison.');
        }

        // Récupère les données de l'inscription pour compléter la note
        $inscription = Inscription::find($request->inscription_id);

        try {
            Note::create([
                'inscription_id' => $request->inscription_id,
                'matiere_id' => $request->matiere_id,
                'semestre_id' => $request->semestre_id,
                'niveau_id' => $inscription->niveau_id,
                'filiere_id' => $inscription->filiere_id,
                'annee_academique_id' => $inscription->annee_academique_id,
                'note' => $request->note,
                'coefficient' => $request->coefficient,
                'appreciation' => $request->appreciation
            ]);

            return redirect()->route('notes.index')->with('success', 'Note créée avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    /**
     * Affiche les détails d'une note spécifique
     *
     * @param Note $note La note à afficher
     * @return \Illuminate\View\View
     */
    public function show(Note $note)
    {
        $note->load(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre', 'anneeAcademique']);
        return view('notes.show', compact('note'));
    }

    /**
     * Affiche le formulaire d'édition d'une note
     *
     * @param Note $note La note à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Note $note)
    {
        $note->load(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre']);
        $statuts = ['saisie' => 'Saisie', 'valide' => 'Validé', 'publie' => 'Publié'];

        return view('notes.edit', compact('note', 'statuts'));
    }

    /**
     * Met à jour une note existante
     *
     * @param Request $request Les données mises à jour
     * @param Note $note La note à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Note $note)
    {
        $request->validate([
            'note' => 'required|numeric|min:0|max:20',
            'coefficient' => 'required|numeric|min:0.1|max:10',
            'appreciation' => 'nullable|string|max:500'
        ]);

        $note->update($request->only(['note', 'coefficient', 'appreciation']));

        return redirect()->route('notes.index')->with('success', 'Note mise à jour avec succès.');
    }

    /**
     * Supprime une note
     *
     * @param Note $note La note à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note supprimée avec succès.');
    }

    /**
     * Saisie groupée de notes pour une inscription et un semestre
     *
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Illuminate\View\View
     */
    public function saisieGroupee(Inscription $inscription, Semestre $semestre)
    {
        // Récupère les matières de la filière, niveau et semestre de l'inscription
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->get();

        // Récupère les notes existantes pour cette inscription et semestre
        $notesExistantes = Note::where('inscription_id', $inscription->id)
            ->where('semestre_id', $semestre->id)
            ->get()
            ->keyBy('matiere_id');

        $semestres = Semestre::all();

        return view('notes.saisie-groupee', compact(
            'inscription',
            'matieres',
            'semestre',
            'notesExistantes',
            'semestres'
        ));
    }

    /**
     * Enregistrement groupé de notes pour une inscription
     *
     * @param Request $request Les données des notes
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeGroupe(Request $request, Inscription $inscription, Semestre $semestre)
    {
        $request->validate([
            'notes' => 'required|array',
            'notes.*.matiere_id' => 'required|exists:matieres,id',
            'notes.*.note' => 'required|numeric|min:0|max:20',
            'notes.*.coefficient' => 'required|numeric|min:0.1|max:10'
        ]);

        try {
            DB::beginTransaction();

            // Crée ou met à jour chaque note
            foreach ($request->notes as $noteData) {
                Note::updateOrCreate(
                    [
                        'inscription_id' => $inscription->id,
                        'matiere_id' => $noteData['matiere_id'],
                        'semestre_id' => $semestre->id
                    ],
                    [
                        'niveau_id' => $inscription->niveau_id,
                        'filiere_id' => $inscription->filiere_id,
                        'annee_academique_id' => $inscription->annee_academique_id,
                        'note' => $noteData['note'],
                        'coefficient' => $noteData['coefficient'],
                        'appreciation' => $noteData['appreciation'] ?? null
                    ]
                );
            }

            DB::commit();

            return redirect()->route('inscriptions.show', $inscription)
                ->with('success', 'Notes enregistrées avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Affiche le bulletin d'une inscription pour un semestre
     *
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Illuminate\View\View
     */
    public function bulletin(Inscription $inscription, Semestre $semestre)
    {
        // Vérifie si le bulletin peut être généré (toutes les notes sont présentes)
        if (!$this->bulletinService->peutGenererBulletin($inscription, $semestre)) {
            return redirect()->back()->with('error', 'Impossible de générer le bulletin: notes manquantes.');
        }

        // Génère les données du bulletin via le service
        $donneesBulletin = $this->bulletinService->genererDonneesBulletin($inscription, $semestre);

        // Passe la variable canGenerate à true puisque la vérification est passée
        $canGenerate = true;

        return view('notes.bulletin', compact('donneesBulletin', 'canGenerate'));
    }

    /**
     * Génère le PDF du bulletin
     *
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Barryvdh\DomPDF\PDF
     */
    public function genererPdf(Inscription $inscription, Semestre $semestre)
    {
        // Vérifie si le bulletin peut être généré
        if (!$this->bulletinService->peutGenererBulletin($inscription, $semestre)) {
            return redirect()->back()->with('error', 'Impossible de générer le bulletin: notes manquantes.');
        }

        // Génère le PDF via le service
        return $this->bulletinService->genererPdf($inscription, $semestre);
    }

    /**
     * API pour récupérer les matières d'une inscription et d'un semestre
     *
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiMatieres(Inscription $inscription, Semestre $semestre)
    {
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->get();

        $notes = Note::where('inscription_id', $inscription->id)
            ->where('semestre_id', $semestre->id)
            ->get()
            ->keyBy('matiere_id');

        return response()->json([
            'matieres' => $matieres,
            'notes' => $notes
        ]);
    }

    /**
     * API pour vérifier si un bulletin peut être généré
     *
     * @param Request $request Les paramètres de vérification
     * @return \Illuminate\Http\JsonResponse
     */
    public function apiVerificationBulletin(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        $inscription = Inscription::find($request->inscription_id);
        $semestre = Semestre::find($request->semestre_id);

        // Compte le nombre de matières pour cette filière, niveau et semestre
        $matieresCount = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->count();

        // Compte le nombre de notes saisies pour cette inscription et semestre
        $notesCount = $inscription->notes()->where('semestre_id', $semestre->id)->count();
        $estComplet = $matieresCount === $notesCount && $matieresCount > 0;

        return response()->json([
            'success' => true,
            'etudiant' => $inscription->nom . ' ' . $inscription->prenom,
            'filiere' => $inscription->filiere->nom,
            'niveau' => $inscription->niveau->nom,
            'semestre' => $semestre->nom,
            'notes_count' => $notesCount,
            'matieres_count' => $matieresCount,
            'est_complet' => $estComplet,
            'message' => $estComplet ?
                'Toutes les notes sont saisies' :
                'Il manque ' . ($matieresCount - $notesCount) . ' note(s)'
        ]);
    }

    /**
     * Régénère un bulletin existant
     *
     * @param Bulletin $bulletin Le bulletin à régénérer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function regenerer(Bulletin $bulletin)
    {
        try {
            // Régénère le bulletin via le service
            $bulletin = $this->bulletinService->regenererBulletin($bulletin);

            return redirect()->route('bulletins.show', $bulletin)
                ->with('success', 'Bulletin régénéré avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}
