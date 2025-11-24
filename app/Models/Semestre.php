<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Semestre extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'numero'];

    public function matieres()
    {
        return $this->hasMany(Matiere::class);
    }

    public function bulletins()
    {
        return $this->hasMany(Bulletin::class);
    }
}