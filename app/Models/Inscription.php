<?php
// app/Models/Inscription.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Matiere;
use App\Models\Note;


class Inscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'matricule',
        'nom',
        'prenom',
        'date_naissance',
        'lieu_naissance',
        'filiere_id',
        'niveau_id',
        'telephone_parent',
        'handicap',
        'boursier',
        'annee_academique_id'
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'handicap' => 'boolean',
        'boursier' => 'boolean'
    ];

    public static function rules()
    {
        return [
            'matricule' => 'required|string|unique:inscriptions,matricule,NULL,id,annee_academique_id,' . request('annee_academique_id'),
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'date_naissance' => 'required|date',
            'lieu_naissance' => 'required|string|max:255',
            'filiere_id' => 'required|exists:filieres,id',
            'niveau_id' => 'required|exists:niveaux,id',
            'telephone_parent' => 'required|string|max:20',
            'annee_academique_id' => 'required|exists:annee_academiques,id'
        ];
    }

    // Relations
    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function paiements()
    {
        return $this->hasMany(Paiement::class);
    }

    public function bulletins()
    {
        return $this->hasMany(Bulletin::class);
    }

    // ✅ CORRECTION : Relation pour accéder aux matières via le niveau et la filière
    public function matieres()
    {
        return $this->hasManyThrough(
            Matiere::class,
            Niveau::class,
            'id', // Clé étrangère sur la table niveaux
            'niveau_id', // Clé étrangère sur la table matières
            'niveau_id', // Clé locale sur la table inscriptions
            'id' // Clé locale sur la table niveaux
        )->where('matieres.filiere_id', $this->filiere_id);
    }

    // Méthodes utilitaires
    public function getNotesSemestre($semestreId)
    {
        return $this->notes()->where('semestre_id', $semestreId)->with('matiere')->get();
    }

    public function getNotesForSemestre($semestreId)
    {
        return $this->getNotesSemestre($semestreId);
    }

    public function hasAllNotesForSemestre($semestreId)
    {
        // Récupère toutes les matières liées à la filière et au niveau de l'inscription
        $matieres = Matiere::where('filiere_id', $this->filiere_id)
            ->where('niveau_id', $this->niveau_id)
            ->where('semestre_id', $semestreId)
            ->pluck('id');

        // Vérifie si une note existe pour chaque matière
        $notesCount = Note::where('inscription_id', $this->id)
            ->whereIn('matiere_id', $matieres)
            ->count();

        return $notesCount === $matieres->count();
    }


    public function calculerMoyenneSemestre($semestreId)
    {
        $notes = $this->getNotesSemestre($semestreId);

        if ($notes->isEmpty()) return 0;

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            $totalPoints += ($note->note * $note->coefficient);
            $totalCoefficients += $note->coefficient;
        }

        return $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;
    }

    public function calculateMoyenneSemestre($semestreId)
    {
        return $this->calculerMoyenneSemestre($semestreId);
    }

    public function peutGenererBulletin($semestreId)
    {
        $matieresCount = Matiere::where('filiere_id', $this->filiere_id)
            ->where('niveau_id', $this->niveau_id)
            ->where('semestre_id', $semestreId)
            ->count();

        $notesCount = $this->notes()->where('semestre_id', $semestreId)->count();

        return $matieresCount === $notesCount && $matieresCount > 0;
    }

    // Accesseur pour les semestres
    public function getSemestresAttribute()
    {
        return \App\Models\Semestre::all();
    }

    // Accesseur pour le nom complet
    public function getNomCompletAttribute()
    {
        return $this->nom . ' ' . $this->prenom;
    }

    // Vérifier si l'étudiant doit payer
    public function doitPayer()
    {
        return !$this->boursier;
    }

    // Scope pour les non-boursiers
    public function scopeNonBoursiers($query)
    {
        return $query->where('boursier', false);
    }
}
