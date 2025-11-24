<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmploiDuTemps extends Model
{
    protected $table = 'emplois_du_temps';
    
    protected $fillable = [
        'jour_semaine',
        'heure_debut',
        'heure_fin',
        'matiere_id',
        'enseignant_id',
        'filiere_id',
        'niveau_id',
        'semestre_id',
        'salle_id',
        'date_debut_semaine',
        'date_fin_semaine',
        'annee_academique_id'
    ];

    protected $casts = [
        'heure_debut' => 'datetime:H:i',
        'heure_fin' => 'datetime:H:i',
        'date_debut_semaine' => 'date',
        'date_fin_semaine' => 'date'
    ];

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function anneeAcademique()
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function salle()
    {
        return $this->belongsTo(Salle::class);
    }
}