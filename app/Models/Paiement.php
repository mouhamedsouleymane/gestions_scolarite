<?php
// app/Models/Paiement.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paiement extends Model
{
    use HasFactory;

    protected $fillable = [
        'inscription_id',
        'montant_a_payer',
        'montant_paye',
        'montant_restant',
        'date_paiement',
        'mode_paiement',
        'statut'
    ];

    protected $casts = [
        'montant_a_payer' => 'decimal:2',
        'montant_paye' => 'decimal:2',
        'montant_restant' => 'decimal:2'
    ];

    public static function boot()
    {
        parent::boot();
        
        static::saving(function ($paiement) {
            // Calcul du montant restant pour ce paiement spécifique
            $paiement->montant_restant = max(0, $paiement->montant_a_payer - $paiement->montant_paye);
            
            // Détermination du statut basé sur le montant payé
            if ($paiement->montant_paye == 0) {
                $paiement->statut = 'en_attente';
            } elseif ($paiement->montant_paye < $paiement->montant_a_payer) {
                $paiement->statut = 'partiel';
            } else {
                $paiement->statut = 'complet';
            }
        });
        
        static::creating(function ($paiement) {
            $inscription = Inscription::find($paiement->inscription_id);
            if ($inscription && $inscription->boursier) {
                throw new \Exception('Les étudiants boursiers ne peuvent pas effectuer de paiements.');
            }
        });
    }

    public function inscription()
    {
        return $this->belongsTo(Inscription::class);
    }

    public function alertes()
    {
        return $this->hasMany(Alerte::class);
    }

    public function getPourcentagePaiementAttribute()
    {
        if ($this->montant_a_payer == 0) return 0;
        return round(($this->montant_paye / $this->montant_a_payer) * 100, 2);
    }

    // Méthodes statiques pour calculer les totaux par étudiant
    public static function getTotalMontantAPayerByInscription($inscriptionId)
    {
        return static::where('inscription_id', $inscriptionId)->sum('montant_a_payer');
    }

    public static function getTotalMontantPayeByInscription($inscriptionId)
    {
        return static::where('inscription_id', $inscriptionId)->sum('montant_paye');
    }

    public static function getTotalRestantByInscription($inscriptionId)
    {
        $totalAPayer = static::getTotalMontantAPayerByInscription($inscriptionId);
        $totalPaye = static::getTotalMontantPayeByInscription($inscriptionId);
        return max(0, $totalAPayer - $totalPaye);
    }

    public static function getStatutGlobalByInscription($inscriptionId)
    {
        $totalAPayer = static::getTotalMontantAPayerByInscription($inscriptionId);
        $totalPaye = static::getTotalMontantPayeByInscription($inscriptionId);
        
        if ($totalPaye == 0) {
            return 'en_attente';
        } elseif ($totalPaye < $totalAPayer) {
            return 'partiel';
        } else {
            return 'complet';
        }
    }
}