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




class BulletinController extends Controller
{
    public function index(Request $request)
    {
        $query = \DB::table('inscriptions')
            ->join('notes', 'inscriptions.id', '=', 'notes.inscription_id')
            ->join('semestres', 'notes.semestre_id', '=', 'semestres.id')
            ->join('filieres', 'inscriptions.filiere_id', '=', 'filieres.id')
            ->join('niveaux', 'inscriptions.niveau_id', '=', 'niveaux.id')
            ->join('annee_academiques', 'inscriptions.annee_academique_id', '=', 'annee_academiques.id')
            ->where('annee_academiques.est_actuelle', true)
            ->whereNotNull('notes.moyenne')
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
                \DB::raw('AVG(notes.moyenne) as moyenne_generale'),
                \DB::raw('MAX(notes.updated_at) as derniere_maj')
            );

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('inscriptions.matricule', 'like', "%{$search}%")
                  ->orWhere('inscriptions.nom', 'like', "%{$search}%")
                  ->orWhere('inscriptions.prenom', 'like', "%{$search}%");
            });
        }

        $bulletinsData = $query->groupBy('inscriptions.id', 'semestres.id', 'inscriptions.nom', 'inscriptions.prenom', 'inscriptions.matricule', 'filieres.nom', 'niveaux.nom', 'semestres.nom')
            ->orderBy('filieres.nom')
            ->orderBy('niveaux.nom')
            ->orderBy('semestres.nom')
            ->paginate(30);

        // Grouper par filière-niveau-semestre
        $bulletinsGroupes = $bulletinsData->getCollection()->groupBy(function($bulletin) {
            return $bulletin->filiere_nom . '|' . $bulletin->niveau_nom . '|' . $bulletin->semestre_nom;
        });
        
        return view('bulletins.index', compact('bulletinsGroupes', 'bulletinsData'));
    }

    public function create()
    {
        return view('bulletins.create', [
            'bulletin' => new Bulletin(), // ← évite l’erreur
            'inscriptions' => Inscription::all(),
            'semestres' => Semestre::all(),
            'matieres' => Matiere::all()
        ]);
    }

    public function store(Request $request)
    {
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

        $bulletin = Bulletin::create([
            'inscription_id' => $request->inscription_id,
            'semestre_id' => $request->semestre_id,
            'notes' => $request->notes,
            'moyenne' => 0 // Calculé après
        ]);

        // Calculer la moyenne
        $bulletin->moyenne = $bulletin->calculateMoyenne();
        $bulletin->save();

        return redirect()->route('bulletins.index')->with('success', 'Bulletin créé avec succès.');
    }

    public function show(Bulletin $bulletin)
    {
        $bulletin->load(['inscription.filiere', 'inscription.niveau', 'inscription.anneeAcademique', 'semestre']);
        return view('bulletins.show', compact('bulletin'));
    }

    public function edit(Bulletin $bulletin)
    {
        $bulletin->load(['inscription:id,nom,prenom,matricule,filiere_id,niveau_id', 'inscription.filiere:id,nom', 'inscription.niveau:id,nom', 'semestre:id,nom']);
        $matieres = Matiere::select(['id', 'nom', 'coefficient'])
            ->where('filiere_id', $bulletin->inscription->filiere_id)
            ->where('niveau_id', $bulletin->inscription->niveau_id)
            ->where('semestre_id', $bulletin->semestre_id)
            ->orderBy('nom')
            ->get();

        return view('bulletins.edit', compact('bulletin', 'matieres'));
    }

    public function update(Request $request, Bulletin $bulletin)
    {
        $request->validate([
            'notes' => 'required|array',
            'notes.*.matiere_id' => 'required|exists:matieres,id',
            'notes.*.note' => 'required|numeric|min:0|max:20',
            'notes.*.coefficient' => 'required|numeric|min:0.1'
        ]);

        $bulletin->update([
            'notes' => $request->notes,
            'moyenne' => 0 // Recalculé après
        ]);

        // Recalculer la moyenne
        $bulletin->moyenne = $bulletin->calculateMoyenne();
        $bulletin->save();

        return redirect()->route('bulletins.index')->with('success', 'Bulletin mis à jour avec succès.');
    }

    public function destroy(Bulletin $bulletin)
    {
        $bulletin->delete();
        return redirect()->route('bulletins.index')->with('success', 'Bulletin supprimé avec succès.');
    }

    public function exportPdf(Bulletin $bulletin)
    {
        $bulletin->load(['inscription.filiere', 'inscription.niveau', 'inscription.anneeAcademique', 'semestre']);

        $pdf = PDF::loadView('bulletins.pdf', compact('bulletin'));
        return $pdf->download('bulletin-' . $bulletin->inscription->matricule . '-' . $bulletin->semestre->nom . '.pdf');
    }

    public function pdf(Bulletin $bulletin)
    {
        return $this->exportPdf($bulletin);
    }

    // API pour récupérer les matières d'une inscription
    public function getMatieres(Inscription $inscription, Semestre $semestre)
    {
        $matieres = Matiere::where('filiere_id', $inscription->filiere_id)
            ->where('niveau_id', $inscription->niveau_id)
            ->where('semestre_id', $semestre->id)
            ->get();

        return response()->json($matieres);
    }
}
