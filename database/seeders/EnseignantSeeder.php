<?php

namespace Database\Seeders;

use App\Models\Enseignant;
use App\Models\Matiere;
use Illuminate\Database\Seeder;

class EnseignantSeeder extends Seeder
{
    public function run(): void
    {
        $prenoms = ['Amadou', 'Fatou', 'Moussa', 'Aissatou', 'Ibrahima', 'Mariama', 'Ousmane', 'Khady', 'Mamadou', 'Awa'];
        $noms = ['Diallo', 'Sow', 'Barry', 'Bah', 'Diop', 'Ndiaye', 'Fall', 'Sy', 'Kane', 'Sarr'];

        $matieres = Matiere::all();
        
        foreach ($matieres as $index => $matiere) {
            $prenom = $prenoms[$index % count($prenoms)];
            $nom = $noms[$index % count($noms)];
            
            Enseignant::create([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => strtolower($prenom . '.' . $nom . $index) . '@ecole.sn',
                'telephone' => '77' . rand(1000000, 9999999),
                'specialite' => $matiere->nom,
                'matiere_id' => $matiere->id,
                'niveau_id' => $matiere->niveau_id,
                'semestre_id' => $matiere->semestre_id,
            ]);
        }
    }
}
