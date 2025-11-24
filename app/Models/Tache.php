<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tache extends Model
{
    use HasFactory;

    protected $table = 'taches';

    protected $fillable = [
        'enseignant_id', 'titre', 'description', 'date_echeance', 'termine'
    ];

    protected $casts = [
        'date_echeance' => 'date',
        'termine' => 'boolean'
    ];

    public function enseignant()
    {
        return $this->belongsTo(Enseignant::class);
    }
}
