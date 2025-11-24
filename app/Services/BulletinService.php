<?php
// app/Services/BulletinService.php
namespace App\Services;

use App\Models\Inscription;
use App\Models\Semestre;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinService
{
    public function genererDonneesBulletin(Inscription $inscription, Semestre $semestre)
    {
        // Récupérer toutes les notes de l'étudiant pour le semestre
        $notes = $inscription->notes()
            ->where('semestre_id', $semestre->id)
            ->with('matiere')
            ->get();

        // Calculer la moyenne générale
        $totalPoints = 0;
        $totalCoefficients = 0;
        $notesData = [];

        foreach ($notes as $note) {
            $points = $note->moyenne * $note->matiere->coefficient;
            $totalPoints += $points;
            $totalCoefficients += $note->matiere->coefficient;

            $notesData[] = [
                'matiere_id' => $note->matiere_id,
                'matiere' => $note->matiere->nom,
                'coefficient' => $note->matiere->coefficient,
                'note' => $note->moyenne,
                'points' => $points,
                'appreciation' => $note->appreciation ?: $this->getAppreciationForNote($note->moyenne)
            ];
        }

        $moyenne = $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;

        return [
            'inscription' => $inscription->load(['filiere', 'niveau', 'anneeAcademique']),
            'semestre' => $semestre,
            'notes' => $notesData,
            'moyenne' => $moyenne,
            'appreciation' => $this->getAppreciationGenerale($moyenne),
            'totalPoints' => $totalPoints,
            'totalCoefficients' => $totalCoefficients
        ];
    }

    public function genererPdf(Inscription $inscription, Semestre $semestre)
    {
        $donnees = $this->genererDonneesBulletin($inscription, $semestre);
        
        // ✅ CORRECTION : Passer les données correctement à la vue
        $pdf = PDF::loadView('notes.bulletin-pdf', [
            'donneesBulletin' => $donnees,
            'inscription' => $donnees['inscription'],
            'semestre' => $donnees['semestre'],
            'notes' => $donnees['notes'],
            'moyenne' => $donnees['moyenne'],
            'appreciation' => $donnees['appreciation'],
            'totalPoints' => $donnees['totalPoints'],
            'totalCoefficients' => $donnees['totalCoefficients']
        ]);
        
        return $pdf->download("bulletin-{$inscription->matricule}-{$semestre->nom}.pdf");
    }

    public function peutGenererBulletin(Inscription $inscription, Semestre $semestre)
    {
        return $inscription->hasAllNotesForSemestre($semestre->id);
    }

    private function getAppreciationGenerale($moyenne)
    {
        if ($moyenne >= 16) return 'Excellente';
        if ($moyenne >= 14) return 'Très bonne';
        if ($moyenne >= 12) return 'Bonne';
        if ($moyenne >= 10) return 'Assez bonne';
        if ($moyenne >= 8) return 'Passable';
        return 'Insuffisante';
    }

    private function getAppreciationForNote($note)
    {
        if ($note >= 16) return 'Excellent';
        if ($note >= 14) return 'Très bien';
        if ($note >= 12) return 'Bien';
        if ($note >= 10) return 'Assez bien';
        if ($note >= 8) return 'Passable';
        return 'Insuffisant';
    }

    

    // Méthode optionnelle pour la régénération des bulletins (si vous implémentez le modèle Bulletin)
    public function regenererBulletin($bulletin)
    {
        // Implémentation pour régénérer un bulletin existant
        // À implémenter lorsque vous créerez le modèle Bulletin
        return $bulletin;
    }
}