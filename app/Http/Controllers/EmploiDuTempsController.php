<?php

namespace App\Http\Controllers;

use App\Models\{EmploiDuTemps, Matiere, Enseignant, Filiere, Niveau, Semestre, AnneeAcademique, Salle};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmploiDuTempsController extends Controller
{
    public function index(Request $request)
    {
        $aujourdhui = now();
        $debutSemaine = $aujourdhui->startOfWeek();
        $finSemaine = $aujourdhui->copy()->endOfWeek();
        
        $query = EmploiDuTemps::with(['matiere', 'enseignant', 'filiere', 'niveau', 'semestre'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('date_debut_semaine', '<=', $finSemaine)
            ->where('date_fin_semaine', '>=', $debutSemaine);

        if ($request->filled('filiere_id')) {
            $query->where('filiere_id', $request->filiere_id);
        }
        if ($request->filled('niveau_id')) {
            $query->where('niveau_id', $request->niveau_id);
        }

        $emplois = $query->orderBy('jour_semaine')->orderBy('heure_debut')->get()
            ->groupBy(['filiere.nom', 'niveau.nom']);

        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        return view('emplois-du-temps.index', compact('emplois', 'filieres', 'niveaux'));
    }

    public function create()
    {
        $matieres = Matiere::with(['filiere', 'niveau'])->get();
        $enseignants = Enseignant::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();
        $salles = Salle::orderBy('nom')->get();

        return view('emplois-du-temps.create', compact('matieres', 'enseignants', 'filieres', 'niveaux', 'semestres', 'salles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_debut_semaine' => 'required|date',
            'date_fin_semaine' => 'required|date|after_or_equal:date_debut_semaine',
            'jours_semaine' => 'required|array|min:1',
            'jours_semaine.*' => 'in:lundi,mardi,mercredi,jeudi,vendredi,samedi',
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'matiere_id' => 'required|exists:matieres,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'semestre_id' => 'required|exists:semestres,id',
            'salle_id' => 'nullable|exists:salles,id'
        ]);

        $anneeAcademique = AnneeAcademique::where('est_actuelle', true)->first();
        
        // Créer un créneau pour chaque jour sélectionné
        foreach ($request->jours_semaine as $jour) {
            // Vérifier conflit de salle (si une salle est choisie)
            if ($request->filled('salle_id')) {
                $conflit = EmploiDuTemps::where('jour_semaine', $jour)
                    ->where('salle_id', $request->salle_id)
                    ->where('annee_academique_id', $anneeAcademique->id)
                    ->where(function ($q) use ($request) {
                        $q->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                          ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                          ->orWhere(function ($qq) use ($request) {
                              $qq->where('heure_debut', '<=', $request->heure_debut)
                                 ->where('heure_fin', '>=', $request->heure_fin);
                          });
                    })
                    ->exists();
                if ($conflit) {
                    return back()->with('error', "Conflit détecté: la salle est déjà prise pour ce créneau ($jour).")->withInput();
                }
            }

            // Vérifier si le créneau existe déjà
            $existant = EmploiDuTemps::where([
                'jour_semaine' => $jour,
                'heure_debut' => $request->heure_debut,
                'filiere_id' => $request->filiere_id,
                'niveau_id' => $request->niveau_id,
                'semestre_id' => $request->semestre_id,
                'annee_academique_id' => $anneeAcademique->id
            ])->first();
            
            if (!$existant) {
                EmploiDuTemps::create([
                    'jour_semaine' => $jour,
                    'heure_debut' => $request->heure_debut,
                    'heure_fin' => $request->heure_fin,
                    'matiere_id' => $request->matiere_id,
                    'enseignant_id' => $request->enseignant_id,
                    'filiere_id' => $request->filiere_id,
                    'niveau_id' => $request->niveau_id,
                    'semestre_id' => $request->semestre_id,
                    'salle_id' => $request->salle_id,
                    'date_debut_semaine' => $request->date_debut_semaine,
                    'date_fin_semaine' => $request->date_fin_semaine,
                    'annee_academique_id' => $anneeAcademique->id
                ]);
            }
        }

        $nombreJours = count($request->jours_semaine);
        return redirect()->route('emplois-du-temps.index')
            ->with('success', "{$nombreJours} créneau(x) ajouté(s) avec succès.");
    }

    public function edit(EmploiDuTemps $emploisDuTemp)
    {
        $matieres = Matiere::with(['filiere', 'niveau'])->get();
        $enseignants = Enseignant::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();
        $salles = Salle::orderBy('nom')->get();

        return view('emplois-du-temps.edit', compact('emploisDuTemp', 'matieres', 'enseignants', 'filieres', 'niveaux', 'semestres', 'salles'));
    }

    public function update(Request $request, EmploiDuTemps $emploisDuTemp)
    {
        $request->validate([
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'matiere_id' => 'required|exists:matieres,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'salle_id' => 'nullable|exists:salles,id'
        ]);

        // Conflit sur update si salle définie
        if ($request->filled('salle_id')) {
            $conflit = EmploiDuTemps::where('jour_semaine', $emploisDuTemp->jour_semaine)
                ->where('salle_id', $request->salle_id)
                ->where('annee_academique_id', $emploisDuTemp->annee_academique_id)
                ->where('id', '!=', $emploisDuTemp->id)
                ->where(function ($q) use ($request) {
                    $q->whereBetween('heure_debut', [$request->heure_debut, $request->heure_fin])
                      ->orWhereBetween('heure_fin', [$request->heure_debut, $request->heure_fin])
                      ->orWhere(function ($qq) use ($request) {
                          $qq->where('heure_debut', '<=', $request->heure_debut)
                             ->where('heure_fin', '>=', $request->heure_fin);
                      });
                })
                ->exists();
            if ($conflit) {
                return back()->with('error', "Conflit détecté: la salle est déjà prise pour ce créneau.")->withInput();
            }
        }

        $emploisDuTemp->update($request->only(['heure_debut', 'heure_fin', 'matiere_id', 'enseignant_id', 'salle_id']));

        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Créneau modifié avec succès.');
    }

    public function destroy(EmploiDuTemps $emploisDuTemp)
    {
        $emploisDuTemp->delete();
        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Créneau supprimé avec succès.');
    }

    public function destroyNiveau(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        $anneeAcademique = AnneeAcademique::where('est_actuelle', true)->first();
        
        EmploiDuTemps::where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('annee_academique_id', $anneeAcademique->id)
            ->delete();

        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Emploi du temps supprimé avec succès.');
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        $filiere = Filiere::find($request->filiere_id);
        $niveau = Niveau::find($request->niveau_id);
        
        $creneaux = EmploiDuTemps::with(['matiere', 'enseignant'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();

        $horaires = $creneaux->groupBy(function($item) {
            return $item->heure_debut->format('H:i') . '-' . $item->heure_fin->format('H:i');
        });

        // Générer automatiquement le message d'avis
        $premierCreneau = $creneaux->first();
        $message = null;
        if ($premierCreneau && $premierCreneau->date_debut_semaine && $premierCreneau->date_fin_semaine) {
            $dateDebut = \Carbon\Carbon::parse($premierCreneau->date_debut_semaine)->format('d');
            $dateFin = \Carbon\Carbon::parse($premierCreneau->date_fin_semaine)->format('d M Y');
            $message = "Il est porté à la connaissance des étudiants en {$filiere->nom} - {$niveau->nom} que les cours de la semaine du {$dateDebut} au {$dateFin} se dérouleront provisoirement comme indiqué ci-dessous.";
        }
        
        $pdf = PDF::loadView('emplois-du-temps.pdf', compact('creneaux', 'horaires', 'filiere', 'niveau', 'message'));
        return $pdf->download("emploi-du-temps-{$filiere->nom}-{$niveau->nom}.pdf");
    }
}