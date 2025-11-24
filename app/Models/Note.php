<?php
// app/Models/Note.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'inscription_id',
        'matiere_id',
        'semestre_id',
        'niveau_id',
        'filiere_id',
        'annee_academique_id',
        'note_evaluation',
        'note_examen',
        'moyenne',
        'coefficient',
        'appreciation',
        'statut'
    ];

    protected $casts = [
        'note_evaluation' => 'decimal:2',
        'note_examen' => 'decimal:2',
        'moyenne' => 'decimal:2',
        'coefficient' => 'decimal:1'
    ];

    // Relations
    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    // Calcul automatique de la moyenne
    public function calculerMoyenne()
    {
        if ($this->note_evaluation !== null && $this->note_examen !== null) {
            $this->moyenne = round(($this->note_evaluation + ($this->note_examen * 2)) / 3, 2);
            $this->appreciation = $this->getAppreciationAuto();
            $this->save();
        }
    }

    // Accesseurs
    public function getPointsAttribute()
    {
        return $this->moyenne * $this->coefficient;
    }

    public function getAppreciationAuto()
    {
        if ($this->moyenne >= 18) return 'Excellent';
        if ($this->moyenne >= 16) return 'Très bien';
        if ($this->moyenne >= 14) return 'Bien';
        if ($this->moyenne >= 12) return 'Assez bien';
        if ($this->moyenne >= 10) return 'Passable';
        if ($this->moyenne >= 8) return 'Insuffisant';
        if ($this->moyenne >= 6) return 'Médiocre';
        return 'Très faible';
    }

    // Observer pour calculer automatiquement
    protected static function boot()
    {
        parent::boot();
        
        static::saving(function ($note) {
            if ($note->note_evaluation !== null && $note->note_examen !== null) {
                $note->moyenne = round(($note->note_evaluation + ($note->note_examen * 2)) / 3, 2);
                $note->appreciation = $note->getAppreciationAuto();
            }
        });
    }

    // Scopes
    public function scopeValidees($query)
    {
        return $query->where('statut', 'valide');
    }

    public function scopePourSemestre($query, $semestreId)
    {
        return $query->where('semestre_id', $semestreId);
    }

    public function scopePourInscription($query, $inscriptionId)
    {
        return $query->where('inscription_id', $inscriptionId);
    }
}