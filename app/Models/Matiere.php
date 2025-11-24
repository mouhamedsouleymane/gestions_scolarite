<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'coefficient', 'semestre_id', 'filiere_id', 'niveau_id'];

    public function semestre()
    {
        return $this->belongsTo(Semestre::class);
    }

    public function filiere()
    {
        return $this->belongsTo(Filiere::class);
    }

    public function niveau()
    {
        return $this->belongsTo(Niveau::class);
    }

    public function inscriptions()
    {
        return $this->belongsToMany(Inscription::class, 'inscription_matiere')
            ->withPivot('note')
            ->withTimestamps();
    }

    public function enseignant()
    {
        return $this->hasOne(Enseignant::class);
    }
}