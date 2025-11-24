<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Salle extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nom', 'type', 'capacite', 'localisation', 'ressources', 'commentaires'
    ];

    protected $casts = [
        'ressources' => 'array',
    ];
}
