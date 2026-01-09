<?php

namespace App\Http\Controllers;

use App\Models\{EmploiDuTemps, Matiere, Enseignant, Filiere, Niveau, Semestre, AnneeAcademique, Salle};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmploiDuTempsController extends Controller
{
    /**
     * Affiche la liste des emplois du temps de la semaine courante avec filtres
     *
     * @param Request $request Les paramètres de filtrage
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $aujourdhui = now();
        $debutSemaine = $aujourdhui->copy()->startOfWeek();
        $finSemaine = $aujourdhui->copy()->endOfWeek();

        $query = EmploiDuTemps::with(['matiere', 'enseignant', 'filiere', 'niveau', 'semestre', 'salle'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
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

    /**
     * Affiche le formulaire de création d'un créneau d'emploi du temps
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupère toutes les données nécessaires pour le formulaire
        $matieres = Matiere::with(['filiere', 'niveau'])->get();
        $enseignants = Enseignant::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();
        $salles = Salle::orderBy('nom')->get();

        return view('emplois-du-temps.create', compact('matieres', 'enseignants', 'filieres', 'niveaux', 'semestres', 'salles'));
    }

    /**
     * Stocke un nouveau créneau d'emploi du temps
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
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

        // Récupère l'année académique actuelle
        $anneeAcademique = AnneeAcademique::where('est_actuelle', true)->first();

        // Créer un créneau pour chaque jour sélectionné
        foreach ($request->jours_semaine as $jour) {
            // Vérifier conflit de salle (si une salle est choisie)
            if ($request->filled('salle_id')) {
                $conflit = EmploiDuTemps::where('jour_semaine', $jour)
                    ->where('salle_id', $request->salle_id)
                    ->where('annee_academique_id', $anneeAcademique->id)
                    ->where(function ($q) use ($request) {
                        // Vérifie les chevauchements d'horaires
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

            // Vérifier si le créneau existe déjà (éviter les doublons)
            $existant = EmploiDuTemps::where([
                'jour_semaine' => $jour,
                'heure_debut' => $request->heure_debut,
                'filiere_id' => $request->filiere_id,
                'niveau_id' => $request->niveau_id,
                'semestre_id' => $request->semestre_id,
                'annee_academique_id' => $anneeAcademique->id
            ])->first();

            // Créer le créneau seulement s'il n'existe pas déjà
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

    /**
     * Affiche le formulaire d'édition d'un créneau d'emploi du temps
     *
     * @param EmploiDuTemps $emploisDuTemp Le créneau à éditer
     * @return \Illuminate\View\View
     */
    public function edit(EmploiDuTemps $emploisDuTemp)
    {
        // Récupère toutes les données nécessaires pour le formulaire d'édition
        $matieres = Matiere::with(['filiere', 'niveau'])->get();
        $enseignants = Enseignant::all();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();
        $salles = Salle::orderBy('nom')->get();

        return view('emplois-du-temps.edit', compact('emploisDuTemp', 'matieres', 'enseignants', 'filieres', 'niveaux', 'semestres', 'salles'));
    }

    /**
     * Met à jour un créneau d'emploi du temps existant
     *
     * @param Request $request Les données du formulaire
     * @param EmploiDuTemps $emploisDuTemp Le créneau à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, EmploiDuTemps $emploisDuTemp)
    {
        // Validation des données pour l'édition
        $request->validate([
            'heure_debut' => 'required|date_format:H:i',
            'heure_fin' => 'required|date_format:H:i|after:heure_debut',
            'matiere_id' => 'required|exists:matieres,id',
            'enseignant_id' => 'required|exists:enseignants,id',
            'salle_id' => 'nullable|exists:salles,id'
        ]);

        // Vérifie les conflits de salle lors de la mise à jour
        if ($request->filled('salle_id')) {
            $conflit = EmploiDuTemps::where('jour_semaine', $emploisDuTemp->jour_semaine)
                ->where('salle_id', $request->salle_id)
                ->where('annee_academique_id', $emploisDuTemp->annee_academique_id)
                ->where('id', '!=', $emploisDuTemp->id)
                ->where(function ($q) use ($request) {
                    // Vérifie les chevauchements d'horaires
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

        // Met à jour uniquement les champs modifiables
        $emploisDuTemp->update($request->only(['heure_debut', 'heure_fin', 'matiere_id', 'enseignant_id', 'salle_id']));

        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Créneau modifié avec succès.');
    }

    /**
     * Supprime un créneau d'emploi du temps
     *
     * @param EmploiDuTemps $emploisDuTemp Le créneau à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(EmploiDuTemps $emploisDuTemp)
    {
        $emploisDuTemp->delete();
        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Créneau supprimé avec succès.');
    }

    /**
     * Supprime tous les emplois du temps d'un niveau spécifique
     *
     * @param Request $request Les paramètres de suppression
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroyNiveau(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        // Récupère l'année académique actuelle
        $anneeAcademique = AnneeAcademique::where('est_actuelle', true)->first();

        // Supprime tous les créneaux pour la filière et niveau spécifiés
        EmploiDuTemps::where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->where('annee_academique_id', $anneeAcademique->id)
            ->delete();

        return redirect()->route('emplois-du-temps.index')
            ->with('success', 'Emploi du temps supprimé avec succès.');
    }

    /**
     * Exporte un emploi du temps en PDF
     *
     * @param Request $request Les paramètres d'export
     * @return \Barryvdh\DomPDF\PDF
     */
    public function exportPdf(Request $request)
    {
        $request->validate([
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id'
        ]);

        $filiere = Filiere::find($request->filiere_id);
        $niveau = Niveau::find($request->niveau_id);

        // Récupère les créneaux pour la filière et niveau spécifiés
        $creneaux = EmploiDuTemps::with(['matiere', 'enseignant', 'salle'])
            ->whereHas('anneeAcademique', fn($q) => $q->where('est_actuelle', true))
            ->where('filiere_id', $request->filiere_id)
            ->where('niveau_id', $request->niveau_id)
            ->orderBy('jour_semaine')
            ->orderBy('heure_debut')
            ->get();

        // Groupe les créneaux par horaire pour l'affichage dans le PDF
        $horaires = $creneaux->groupBy(function($item) {
            return $item->heure_debut->format('H:i') . '-' . $item->heure_fin->format('H:i');
        });

        // Génère automatiquement le message d'avis avec les dates de la semaine
        $premierCreneau = $creneaux->first();
        $message = null;
        if ($premierCreneau && $premierCreneau->date_debut_semaine && $premierCreneau->date_fin_semaine) {
            $dateDebut = \Carbon\Carbon::parse($premierCreneau->date_debut_semaine)->format('d');
            $dateFin = \Carbon\Carbon::parse($premierCreneau->date_fin_semaine)->format('d M Y');
            $message = "Il est porté à la connaissance des étudiants en {$filiere->nom} - {$niveau->nom} que les cours de la semaine du {$dateDebut} au {$dateFin} se dérouleront provisoirement comme indiqué ci-dessous.";
        }

        // Génère et télécharge le PDF
        $pdf = PDF::loadView('emplois-du-temps.pdf', compact('creneaux', 'horaires', 'filiere', 'niveau', 'message'));
        return $pdf->download("emploi-du-temps-{$filiere->nom}-{$niveau->nom}.pdf");
    }
}
