<?php
// app/Models/Bulletin.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bulletin extends Model
{
    use HasFactory;

    protected $fillable = [
        'inscription_id',
        'semestre_id',
        'notes',
        'moyenne',
        'appreciation',
        'statut',
        'rang',
        'effectif_classe',
        'moyenne_generale'
    ];

    protected $casts = [
        'notes' => 'array',
        'moyenne' => 'decimal:2',
        'moyenne_generale' => 'decimal:2'
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'inscription_id', 'inscription_id')
                    ->where('semestre_id', $this->semestre_id);
    }

    public function calculateMoyenne()
    {
        $notes = $this->inscription->notes()->where('semestre_id', $this->semestre_id)->get();
        
        if ($notes->isEmpty()) return 0;

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            $totalPoints += ($note->note * $note->coefficient);
            $totalCoefficients += $note->coefficient;
        }

        return $totalCoefficients > 0 ? round($totalPoints / $totalCoefficients, 2) : 0;
    }

    public function getAppreciationGeneraleAttribute()
    {
        $moyenne = $this->moyenne_generale ?? $this->moyenne;

        if ($moyenne >= 16) return 'Excellent';
        if ($moyenne >= 14) return 'Très Bien';
        if ($moyenne >= 12) return 'Bien';
        if ($moyenne >= 10) return 'Assez Bien';
        if ($moyenne >= 8) return 'Passable';
        return 'Insuffisant';
    }

    public static function boot()
    {
        parent::boot();
        
        static::creating(function ($bulletin) {
            $bulletin->moyenne_generale = $bulletin->calculateMoyenne();
            $bulletin->statut = $bulletin->statut ?? 'brouillon';
        });
    }
}