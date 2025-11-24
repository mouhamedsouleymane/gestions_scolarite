<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CahierDeTexte extends Model
{
    use HasFactory;

    protected $table = 'cahier_de_textes';

    protected $fillable = [
        'enseignant_id', 'matiere_id', 'date_seance', 'titre', 'contenu', 'devoirs', 'ressources'
    ];

    protected $casts = [
        'ressources' => 'array',
        'date_seance' => 'date'
    ];

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }

    public function matiere()
    {
        return $this->belongsTo(Matiere::class);
    }
}
