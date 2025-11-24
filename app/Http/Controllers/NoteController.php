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

    public function __construct(BulletinService $bulletinService)
    {
        $this->bulletinService = $bulletinService;
    }

    // Liste de toutes les notes
    public function index(Request $request)
    {
        $query = Note::with(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre', 'filiere', 'niveau']);

        // Filtres
        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->filiere_id);
        }

        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        if ($request->filled('semestre_id')) {
            $query->where('semestre_id', $request->semestre_id);
        }



        $notes = $query->whereHas('inscription.anneeAcademique', function($q) {
                $q->where('est_actuelle', true);
            })->orderBy('filiere_id')->orderBy('niveau_id')->orderBy('semestre_id')->get();
        
        // Regrouper les notes par filière, niveau, semestre et matière
        $notesGroupees = $notes->groupBy(function($note) {
            return $note->filiere->nom . '|' . $note->niveau->nom . '|' . $note->semestre->nom . '|' . $note->matiere->nom;
        });
        
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        return view('notes.index', compact('notesGroupees', 'filieres', 'niveaux', 'semestres', 'notes'));
    }

    // Formulaire de création d'une note individuelle
    public function create(Request $request)
    {
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();
        
        // Filtrer les matières selon la filière, niveau et semestre sélectionnés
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
        
        if ($request->filled(['filiere_id', 'niveau_id', 'semestre_id', 'matiere_id'])) {
            // Vérifier si les notes ont déjà été saisies pour cette matière
            $notesSaisies = Note::where('matiere_id', $request->matiere_id)
                ->where('semestre_id', $request->semestre_id)
                ->where('filiere_id', $request->filiere_id)
                ->where('niveau_id', $request->niveau_id)
                ->exists();
                
            if ($notesSaisies) {
                return redirect()->route('notes.create')
                    ->with('error', 'Les notes pour cette matière ont déjà été saisies.');
            }
            
            $inscriptions = Inscription::where('filiere_id', $request->filiere_id)
                ->where('niveau_id', $request->niveau_id)
                ->whereHas('anneeAcademique', function($q) {
                    $q->where('est_actuelle', true);
                })
                ->get();
                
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

    // Enregistrement groupé de notes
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

        // Vérifier si les notes ont déjà été saisies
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

    // Enregistrement d'une note individuelle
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

        // Vérifier l'unicité
        $exists = Note::where('inscription_id', $request->inscription_id)
            ->where('matiere_id', $request->matiere_id)
            ->where('semestre_id', $request->semestre_id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Une note existe déjà pour cette combinaison.');
        }

        // Récupérer les données de l'inscription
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

    // Affichage d'une note
    public function show(Note $note)
    {
        $note->load(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre', 'anneeAcademique']);
        return view('notes.show', compact('note'));
    }

    // Formulaire d'édition d'une note
    public function edit(Note $note)
    {
        $note->load(['inscription.filiere', 'inscription.niveau', 'matiere', 'semestre']);
        $statuts = ['saisie' => 'Saisie', 'valide' => 'Validé', 'publie' => 'Publié'];

        return view('notes.edit', compact('note', 'statuts'));
    }

    // Mise à jour d'une note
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

    // Suppression d'une note
    public function destroy(Note $note)
    {
        $note->delete();
        return redirect()->route('notes.index')->with('success', 'Note supprimée avec succès.');
    }

    // Saisie groupée pour une inscription et un semestre
    public function saisieGroupee(Inscription $inscription, Semestre $semestre)
    {
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->get();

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

    // Enregistrement groupé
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

    // Affichage du bulletin
    public function bulletin(Inscription $inscription, Semestre $semestre)
    {
        // Vérifier si le bulletin peut être généré
        if (!$this->bulletinService->peutGenererBulletin($inscription, $semestre)) {
            return redirect()->back()->with('error', 'Impossible de générer le bulletin: notes manquantes.');
        }

        // Générer les données du bulletin
        $donneesBulletin = $this->bulletinService->genererDonneesBulletin($inscription, $semestre);

        // Passer la variable canGenerate à true puisque nous avons vérifié que c'est possible
        $canGenerate = true;

        return view('notes.bulletin', compact('donneesBulletin', 'canGenerate'));
    }

    // Génération PDF du bulletin
    public function genererPdf(Inscription $inscription, Semestre $semestre)
    {
        // Vérifier si le bulletin peut être généré
        if (!$this->bulletinService->peutGenererBulletin($inscription, $semestre)) {
            return redirect()->back()->with('error', 'Impossible de générer le bulletin: notes manquantes.');
        }

        return $this->bulletinService->genererPdf($inscription, $semestre);
    }

    // API pour les matières d'une inscription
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

    // API pour vérifier si un bulletin peut être généré
    public function apiVerificationBulletin(Request $request)
    {
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'semestre_id' => 'required|exists:semestres,id'
        ]);

        $inscription = Inscription::find($request->inscription_id);
        $semestre = Semestre::find($request->semestre_id);

        $matieresCount = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->count();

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

    // Régénération d'un bulletin existant
    public function regenerer(Bulletin $bulletin)
    {
        try {
            // Cette méthode nécessite le modèle Bulletin
            // Si vous n'avez pas encore créé le modèle Bulletin, commentez cette méthode temporairement
            $bulletin = $this->bulletinService->regenererBulletin($bulletin);

            return redirect()->route('bulletins.show', $bulletin)
                ->with('success', 'Bulletin régénéré avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
}