<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Semestre;
use Illuminate\Database\Seeder;

class MatiereSeeder extends Seeder
{
    public function run(): void
    {
        $filieres = Filiere::all();
        $niveaux = Niveau::all();
        $semestres = Semestre::all();

        $matieresParFiliere = [
            'Informatique' => [
                1 => ['Algorithmique', 'Programmation C', 'Mathématiques', 'Architecture des ordinateurs'],
                2 => ['Structures de données', 'Programmation Java', 'Base de données', 'Systèmes d\'exploitation'],
            ],
            'Gestion' => [
                1 => ['Introduction à la gestion', 'Comptabilité générale', 'Économie', 'Mathématiques financières'],
                2 => ['Gestion financière', 'Management', 'Statistiques', 'Droit des affaires'],
            ],
            'Comptabilité' => [
                1 => ['Comptabilité générale I', 'Mathématiques', 'Économie générale', 'Droit commercial'],
                2 => ['Comptabilité générale II', 'Fiscalité', 'Analyse financière', 'Comptabilité analytique'],
            ],
            'Marketing' => [
                1 => ['Fondamentaux du marketing', 'Comportement du consommateur', 'Communication', 'Statistiques'],
                2 => ['Marketing digital', 'Études de marché', 'Stratégie marketing', 'Publicité'],
            ],
            'Ressources Humaines' => [
                1 => ['Introduction aux RH', 'Psychologie du travail', 'Droit du travail', 'Communication'],
                2 => ['Gestion des talents', 'Formation et développement', 'Paie et administration', 'Relations sociales'],
            ],
            'Logistique' => [
                1 => ['Introduction à la logistique', 'Gestion des stocks', 'Transport', 'Mathématiques'],
                2 => ['Supply Chain', 'Entreposage', 'Logistique internationale', 'Gestion des achats'],
            ],
            'Commerce International' => [
                1 => ['Commerce international', 'Techniques de vente', 'Économie', 'Anglais commercial'],
                2 => ['Négociation commerciale', 'E-commerce', 'Droit commercial', 'Marketing international'],
            ],
        ];

        foreach ($filieres as $filiere) {
            foreach ($niveaux as $niveau) {
                foreach ($semestres as $semestre) {
                    $matieres = $matieresParFiliere[$filiere->nom][$semestre->numero] ?? [];
                    
                    foreach ($matieres as $nomMatiere) {
                        Matiere::create([
                            'nom' => $nomMatiere,
                            'coefficient' => rand(1, 3),
                            'filiere_id' => $filiere->id,
                            'niveau_id' => $niveau->id,
                            'semestre_id' => $semestre->id,
                        ]);
                    }
                }
            }
        }
    }
}
