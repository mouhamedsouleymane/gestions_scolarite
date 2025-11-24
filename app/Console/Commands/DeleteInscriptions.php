<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Inscription;
use App\Models\AnneeAcademique;

class DeleteInscriptions extends Command
{
    protected $signature = 'inscriptions:delete {annee}';
    protected $description = 'Delete inscriptions for a specific academic year';

    public function handle()
    {
        $annee = $this->argument('annee');
        
        $anneeAcademique = AnneeAcademique::where('annee', $annee)->first();
        
        if (!$anneeAcademique) {
            $this->error("Année académique {$annee} non trouvée");
            return 1;
        }
        
        $count = Inscription::where('annee_academique_id', $anneeAcademique->id)->count();
        Inscription::where('annee_academique_id', $anneeAcademique->id)->delete();
        
        $this->info("Supprimé: {$count} inscriptions pour l'année {$annee}");
        return 0;
    }
}