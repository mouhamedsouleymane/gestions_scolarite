<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stage extends Model
{
    use HasFactory;

    protected $fillable = [
        'inscription_id',
        'institution_accueil',
        'enseignant_id',
        'annee_academique_id',
        'date_debut',
        'date_fin'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date'
    ];

    // Relations
    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    // Accesseurs
    public function getNomEtudiantAttribute()
    {
        return $this->inscription->nom_complet;
    }

    public function getNomEncadreurAttribute()
    {
        return $this->enseignant->nom_complet;
    }
}
