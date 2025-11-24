<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Niveau extends Model
{
    use HasFactory;

    protected $fillable = ['nom'];

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class);
    }

    public function matieres()
    {
        return $this->hasMany(Matiere::class);
    }

    public function filieres()
    {
        return $this->belongsToMany(Filiere::class, 'matieres')
            ->withPivot('semestre_id')
            ->withTimestamps();
    }
}