<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alerte extends Model
{
    protected $fillable = [
        'type',
        'titre',
        'message',
        'inscription_id',
        'paiement_id',
        'lu',
        'priorite'
    ];

    protected $casts = [
        'lu' => 'boolean'
    ];

    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function paiement()
    {
        return $this->belongsTo(Paiement::class);
    }
}