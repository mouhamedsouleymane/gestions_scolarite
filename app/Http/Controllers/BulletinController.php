<?php

namespace App\Http\Controllers;

use App\Models\Bulletin;
use App\Models\Inscription;
use App\Models\Semestre;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Filiere;
use App\Models\Niveau;
use Illuminate\Support\Facades\DB;

class BulletinController extends Controller
{
    /**
     * Affiche la liste des bulletins avec recherche et pagination
     *
     * @param Request $request Les paramètres de recherche
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Requête complexe pour récupérer les bulletins avec toutes les relations nécessaires
        $query = DB::table('inscriptions')
            ->join('notes', 'inscriptions.id', '=', 'notes.inscription_id')
            ->join('semestres', 'notes.semestre_id', '=', 'semestres.id')
            ->join('filieres', 'inscriptions.filiere_id', '=', 'filieres.id')
            ->join('niveaux', 'inscriptions.niveau_id', '=', 'niveaux.id')
            ->join('annee_academiques', 'inscriptions.annee_academique_id', '=', 'annee_academiques.id')
            // Filtre sur l'année académique actuelle
            ->where('annee_academiques.est_actuelle', true)
            // Exclut les inscriptions sans moyenne calculée
            ->whereNotNull('notes.moyenne')
            // Sous-requête pour vérifier que toutes les matières du semestre ont des notes
            ->whereExists(function($subquery) {
                $subquery->selectRaw('1')
                    ->from('notes as n2')
                    ->whereColumn('n2.inscription_id', 'inscriptions.id')
                    ->whereColumn('n2.semestre_id', 'semestres.id')
                    ->whereNotNull('n2.moyenne')
                    ->havingRaw('COUNT(n2.id) = (
                        SELECT COUNT(*) FROM matieres m
                        WHERE m.filiere_id = inscriptions.filiere_id
                        AND m.niveau_id = inscriptions.niveau_id
                        AND m.semestre_id = semestres.id
                    )');
            })
            ->select(
                'inscriptions.id as inscription_id',
                'inscriptions.nom',
                'inscriptions.prenom',
                'inscriptions.matricule',
                'filieres.nom as filiere_nom',
                'niveaux.nom as niveau_nom',
                'semestres.id as semestre_id',
                'semestres.nom as semestre_nom',
                DB::raw('AVG(notes.moyenne) as moyenne_generale'),
                DB::raw('MAX(notes.updated_at) as derniere_maj')
            );

        // Filtre de recherche par matricule, nom ou prénom
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('inscriptions.matricule', 'like', "%{$search}%")
                  ->orWhere('inscriptions.nom', 'like', "%{$search}%")
                  ->orWhere('inscriptions.prenom', 'like', "%{$search}%");
            });
        }

        // Pagination des résultats (30 par page)
        $bulletinsData = $query->groupBy('inscriptions.id', 'semestres.id', 'inscriptions.nom', 'inscriptions.prenom', 'inscriptions.matricule', 'filieres.nom', 'niveaux.nom', 'semestres.nom')
            ->orderBy('filieres.nom')
            ->orderBy('niveaux.nom')
            ->orderBy('semestres.nom')
            ->paginate(30);

        // Grouper les bulletins par filière-niveau-semestre pour l'affichage
        $bulletinsGroupes = $bulletinsData->getCollection()->groupBy(function($bulletin) {
            return $bulletin->filiere_nom . '|' . $bulletin->niveau_nom . '|' . $bulletin->semestre_nom;
        });

        return view('bulletins.index', compact('bulletinsGroupes', 'bulletinsData'));
    }

    /**
     * Affiche le formulaire de création d'un bulletin
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('bulletins.create', [
            'bulletin' => new Bulletin(), // Instance vide pour éviter les erreurs
            'inscriptions' => Inscription::all(),
            'semestres' => Semestre::all(),
            'matieres' => Matiere::all()
        ]);
    }

    /**
     * Stocke un nouveau bulletin
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $request->validate([
            'inscription_id' => 'required|exists:inscriptions,id',
            'semestre_id' => 'required|exists:semestres,id',
            'notes' => 'required|array',
            'notes.*.matiere_id' => 'required|exists:matieres,id',
            'notes.*.note' => 'required|numeric|min:0|max:20',
            'notes.*.coefficient' => 'required|numeric|min:0.1'
        ]);

        // Vérifier si un bulletin existe déjà pour cette inscription et ce semestre
        $existingBulletin = Bulletin::where('inscription_id', $request->inscription_id)
            ->where('semestre_id', $request->semestre_id)
            ->first();

        if ($existingBulletin) {
            return redirect()->back()->with('error', 'Un bulletin existe déjà pour cette inscription et ce semestre.');
        }

        // Création du bulletin avec moyenne initiale à 0
        $bulletin = Bulletin::create([
            'inscription_id' => $request->inscription_id,
            'semestre_id' => $request->semestre_id,
            'notes' => $request->notes,
            'moyenne' => 0 // Calculé après
        ]);

        // Calculer la moyenne pondérée
        $bulletin->moyenne = $bulletin->calculateMoyenne();
        $bulletin->save();

        return redirect()->route('bulletins.index')->with('success', 'Bulletin créé avec succès.');
    }

    /**
     * Affiche les détails d'un bulletin spécifique
     *
     * @param Bulletin $bulletin Le bulletin à afficher
     * @return \Illuminate\View\View
     */
    public function show(Bulletin $bulletin)
    {
        // Charge toutes les relations nécessaires pour l'affichage
        $bulletin->load(['inscription.filiere', 'inscription.niveau', 'inscription.anneeAcademique', 'semestre']);
        return view('bulletins.show', compact('bulletin'));
    }

    /**
     * Affiche le formulaire d'édition d'un bulletin
     *
     * @param Bulletin $bulletin Le bulletin à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Bulletin $bulletin)
    {
        // Charge les relations minimales nécessaires pour l'édition
        $bulletin->load(['inscription:id,nom,prenom,matricule,filiere_id,niveau_id', 'inscription.filiere:id,nom', 'inscription.niveau:id,nom', 'semestre:id,nom']);

        // Récupère les matières spécifiques à la filière, niveau et semestre de l'inscription
        $matieres = Matiere::select(['id', 'nom', 'coefficient'])
            ->where('filiere_id', $bulletin->inscription->filiere_id)
            ->where('niveau_id', $bulletin->inscription->niveau_id)
            ->where('semestre_id', $bulletin->semestre_id)
            ->orderBy('nom')
            ->get();

        return view('bulletins.edit', compact('bulletin', 'matieres'));
    }

    /**
     * Met à jour un bulletin existant
     *
     * @param Request $request Les données du formulaire
     * @param Bulletin $bulletin Le bulletin à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Bulletin $bulletin)
    {
        // Validation des notes
        $request->validate([
            'notes' => 'required|array',
            'notes.*.matiere_id' => 'required|exists:matieres,id',
            'notes.*.note' => 'required|numeric|min:0|max:20',
            'notes.*.coefficient' => 'required|numeric|min:0.1'
        ]);

        // Mise à jour des notes avec moyenne initiale à 0
        $bulletin->update([
            'notes' => $request->notes,
            'moyenne' => 0 // Recalculé après
        ]);

        // Recalculer la moyenne pondérée
        $bulletin->moyenne = $bulletin->calculateMoyenne();
        $bulletin->save();

        return redirect()->route('bulletins.index')->with('success', 'Bulletin mis à jour avec succès.');
    }

    /**
     * Supprime un bulletin
     *
     * @param Bulletin $bulletin Le bulletin à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Bulletin $bulletin)
    {
        $bulletin->delete();
        return redirect()->route('bulletins.index')->with('success', 'Bulletin supprimé avec succès.');
    }

    /**
     * Exporte un bulletin en PDF
     *
     * @param Bulletin $bulletin Le bulletin à exporter
     * @return \Barryvdh\DomPDF\PDF
     */
    public function exportPdf(Bulletin $bulletin)
    {
        // Charge les relations pour le PDF
        $bulletin->load(['inscription.filiere', 'inscription.niveau', 'inscription.anneeAcademique', 'semestre']);

        // Génère le PDF avec la vue dédiée
        $pdf = PDF::loadView('bulletins.pdf', compact('bulletin'));

        // Télécharge le PDF avec un nom de fichier personnalisé
        return $pdf->download('bulletin-' . $bulletin->inscription->matricule . '-' . $bulletin->semestre->nom . '.pdf');
    }

    /**
     * Affiche un bulletin en PDF (alias de exportPdf)
     *
     * @param Bulletin $bulletin Le bulletin à afficher
     * @return \Barryvdh\DomPDF\PDF
     */
    public function pdf(Bulletin $bulletin)
    {
        return $this->exportPdf($bulletin);
    }

    /**
     * API pour récupérer les matières d'une inscription et d'un semestre
     *
     * @param Inscription $inscription L'inscription concernée
     * @param Semestre $semestre Le semestre concerné
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMatieres(Inscription $inscription, Semestre $semestre)
    {
        // Récupère les matières spécifiques à la filière, niveau et semestre
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->get();

        return response()->json($matieres);
    }
}
