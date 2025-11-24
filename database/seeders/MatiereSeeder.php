<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matiere;

class MatiereSeeder extends Seeder
{
    public function run()
    {
        $matieres = [
            // Informatique - L1
            ['nom' => 'Algorithmique', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Mathématiques', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Programmation', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 1, 'semestre_id' => 2],
            ['nom' => 'Base de données', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 1, 'semestre_id' => 2],
            // Informatique - L2
            ['nom' => 'Réseaux', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Systèmes', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Web Development', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 2, 'semestre_id' => 2],
            ['nom' => 'Sécurité', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 2, 'semestre_id' => 2],
            
            // Gestion - L1
            ['nom' => 'Économie générale', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Comptabilité générale', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Management', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 1, 'semestre_id' => 2],
            ['nom' => 'Statistiques', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 1, 'semestre_id' => 2],
            // Gestion - L2
            ['nom' => 'Finance d\'entreprise', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Contrôle de gestion', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Stratégie', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 2, 'semestre_id' => 2],
            ['nom' => 'Audit', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 2, 'semestre_id' => 2],
            
            // Comptabilité - L1
            ['nom' => 'Comptabilité générale', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Droit des affaires', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Comptabilité analytique', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 1, 'semestre_id' => 2],
            ['nom' => 'Fiscalité', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 1, 'semestre_id' => 2],
            // Comptabilité - L2
            ['nom' => 'Consolidation', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Normes IFRS', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Audit comptable', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 2, 'semestre_id' => 2],
            ['nom' => 'Fiscalité avancée', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 2, 'semestre_id' => 2],
            
            // Marketing - L1
            ['nom' => 'Marketing fondamental', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Comportement consommateur', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Marketing digital', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 1, 'semestre_id' => 2],
            ['nom' => 'Communication', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 1, 'semestre_id' => 2],
            // Marketing - L2
            ['nom' => 'Marketing stratégique', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'E-commerce', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Brand Management', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 2, 'semestre_id' => 2],
            ['nom' => 'Marketing international', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 2, 'semestre_id' => 2],
            
            // RH - L1
            ['nom' => 'Psychologie du travail', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Sociologie', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 1, 'semestre_id' => 1],
            ['nom' => 'Droit du travail', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 1, 'semestre_id' => 2],
            ['nom' => 'Communication RH', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 1, 'semestre_id' => 2],
            // RH - L2
            ['nom' => 'Gestion des talents', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Formation', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 2, 'semestre_id' => 1],
            ['nom' => 'Paie et administration', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 2, 'semestre_id' => 2],
            ['nom' => 'Relations sociales', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 2, 'semestre_id' => 2],
            
            // Informatique - L3
            ['nom' => 'Intelligence Artificielle', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Génie logiciel', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Projet professionnel', 'coefficient' => 4, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Systèmes distribués', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Stage entreprise', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Architecture logicielle', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 3, 'semestre_id' => 2],
            
            // Gestion - L3
            ['nom' => 'Entrepreneuriat', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Mémoire L3', 'coefficient' => 4, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Gestion de projet', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Finance internationale', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Innovation', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Leadership', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 3, 'semestre_id' => 2],
            
            // Comptabilité - L3
            ['nom' => 'Analyse financière', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Comptabilité internationale', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Contrôle budgétaire', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Expertise comptable', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Droit fiscal', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Systèmes d\'information', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 3, 'semestre_id' => 2],
            
            // Marketing - L3
            ['nom' => 'Marketing avancé', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Publicité', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Relation client', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Marketing sensoriel', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Neuromarketing', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Marketing mobile', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 3, 'semestre_id' => 2],
            
            // RH - L3
            ['nom' => 'GRH stratégique', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Recrutement', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Évaluation performance', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 1],
            ['nom' => 'Diversité inclusion', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'Bien-être au travail', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 2],
            ['nom' => 'SIRH', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 3, 'semestre_id' => 2],
            
            // Informatique - M1
            ['nom' => 'Recherche appliquée', 'coefficient' => 4, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Big Data', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Cloud Computing', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Innovation technologique', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Blockchain', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'IoT', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 4, 'semestre_id' => 2],
            
            // Gestion - M1
            ['nom' => 'Management stratégique', 'coefficient' => 4, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Transformation digitale', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Gouvernance', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'RSE', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Gestion des risques', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Intelligence économique', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 4, 'semestre_id' => 2],
            
            // Comptabilité - M1
            ['nom' => 'Contrôle interne', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Audit financier', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Reporting', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Forensic', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Compliance', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Data Analytics', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 4, 'semestre_id' => 2],
            
            // Marketing - M1
            ['nom' => 'Marketing international', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Marketing data', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Growth Hacking', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Marketing automation', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Influence marketing', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Marketing éthique', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 4, 'semestre_id' => 2],
            
            // RH - M1
            ['nom' => 'Leadership RH', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Analytics RH', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Change management', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 1],
            ['nom' => 'Talent acquisition', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Employee experience', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 2],
            ['nom' => 'Future of work', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 4, 'semestre_id' => 2],
            
            // Informatique - M2
            ['nom' => 'Thèse professionnelle', 'coefficient' => 5, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'IA avancée', 'coefficient' => 3, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Cybersecurity', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Expertise technique', 'coefficient' => 4, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'DevOps', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Architecture entreprise', 'coefficient' => 2, 'filiere_id' => 1, 'niveau_id' => 5, 'semestre_id' => 2],
            
            // Gestion - M2
            ['nom' => 'Mémoire M2', 'coefficient' => 5, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Stratégie avancée', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Consulting', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Executive leadership', 'coefficient' => 3, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Business model', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Disruption', 'coefficient' => 2, 'filiere_id' => 2, 'niveau_id' => 5, 'semestre_id' => 2],
            
            // Comptabilité - M2
            ['nom' => 'Audit expert', 'coefficient' => 4, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Expertise judiciaire', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Conseil fiscal', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Commissariat comptes', 'coefficient' => 3, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Finance digitale', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'ESG Reporting', 'coefficient' => 2, 'filiere_id' => 3, 'niveau_id' => 5, 'semestre_id' => 2],
            
            // Marketing - M2
            ['nom' => 'Stratégie marketing', 'coefficient' => 4, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Marketing research', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Brand strategy', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Marketing innovation', 'coefficient' => 3, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Customer journey', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Marketing transformation', 'coefficient' => 2, 'filiere_id' => 4, 'niveau_id' => 5, 'semestre_id' => 2],
            
            // RH - M2
            ['nom' => 'Consulting RH', 'coefficient' => 4, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'Transformation RH', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'People strategy', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 1],
            ['nom' => 'HR Business Partner', 'coefficient' => 3, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'Agile HR', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 2],
            ['nom' => 'HR Tech', 'coefficient' => 2, 'filiere_id' => 5, 'niveau_id' => 5, 'semestre_id' => 2],
        ];

        foreach ($matieres as $matiere) {
            Matiere::firstOrCreate(
                [
                    'nom' => $matiere['nom'],
                    'filiere_id' => $matiere['filiere_id'],
                    'niveau_id' => $matiere['niveau_id'],
                    'semestre_id' => $matiere['semestre_id']
                ],
                $matiere
            );
        }
    }
}