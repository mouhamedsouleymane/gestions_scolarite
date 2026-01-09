<?php

namespace Database\Seeders;

use App\Models\Inscription;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\AnneeAcademique;
use Illuminate\Database\Seeder;

class InscriptionSeeder extends Seeder
{
    public function run(): void
    {
        $annee = AnneeAcademique::where('annee', '2025-2026')->first();
        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        $prenoms = ['Abdoulaye', 'Fatima', 'Moussa', 'Aissatou', 'Ibrahima', 'Mariama', 'Ousmane', 'Khady', 'Mamadou', 'Awa', 'Cheikh', 'Aminata', 'Saliou', 'Ndeye', 'Modou'];
        $noms = ['Diallo', 'Sow', 'Barry', 'Bah', 'Diop', 'Ndiaye', 'Fall', 'Sy', 'Kane', 'Sarr', 'Cisse', 'Gueye', 'Toure', 'Faye', 'Diouf'];
        $lieux = ['Dakar', 'Thiès', 'Saint-Louis', 'Kaolack', 'Ziguinchor', 'Louga', 'Tambacounda', 'Kolda'];

        $counter = 1;

        foreach ($filieres as $filiere) {
            foreach ($niveaux as $niveau) {
                for ($i = 0; $i < 8; $i++) {
                    $prenom = $prenoms[($counter + $i) % count($prenoms)];
                    $nom = $noms[($counter + $i) % count($noms)];
                    
                    Inscription::create([
                        'matricule' => 'ETU' . str_pad($counter, 5, '0', STR_PAD_LEFT),
                        'nom' => $nom,
                        'prenom' => $prenom,
                        'date_naissance' => now()->subYears(rand(18, 25))->format('Y-m-d'),
                        'lieu_naissance' => $lieux[$counter % count($lieux)],
                        'filiere_id' => $filiere->id,
                        'niveau_id' => $niveau->id,
                        'telephone_parent' => '77' . rand(1000000, 9999999),
                        'handicap' => rand(0, 10) === 0,
                        'boursier' => rand(0, 3) === 0,
                        'annee_academique_id' => $annee->id,
                    ]);
                    
                    $counter++;
                }
            }
        }
    }
}
