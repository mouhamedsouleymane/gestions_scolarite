<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Inscription;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;

class InscriptionSeeder extends Seeder
{
    public function run()
    {
        // Créer l'année académique 2025-2026
        $anneeAcademique = AnneeAcademique::firstOrCreate(
            ['annee' => '2025-2026'],
            ['est_actuelle' => false]
        );

        $filieres = Filiere::all();
        $niveaux = Niveau::all();

        $noms = [
            'KOUAME', 'TRAORE', 'KONE', 'BAMBA', 'YAO', 'OUATTARA', 'DIABATE', 'SANGARE', 'DOUMBIA', 'CAMARA',
            'TOURE', 'DIALLO', 'BARRY', 'SOW', 'KEITA', 'CISSE', 'DRAME', 'FOFANA', 'KONATE', 'SYLLA',
            'DIARRA', 'COULIBALY', 'SIDIBE', 'BAGAYOKO', 'MAIGA', 'DIAKITE', 'SISSOKO', 'TRAORE', 'SAMAKE', 'DEMBELE',
            'KONE', 'DIABY', 'KABA', 'CONDE', 'BANGOURA', 'SOUMAH', 'CAMARA', 'BARRY', 'DIALLO', 'BALDE',
            'TOURE', 'SYLLA', 'DIOP', 'FALL', 'NDIAYE', 'SARR', 'BA', 'GUEYE', 'SECK'
        ];

        $prenoms = [
            'Jean', 'Marie', 'Paul', 'Fatou', 'Aminata', 'Ibrahim', 'Aissata', 'Moussa', 'Kadiatou', 'Sekou',
            'Mariam', 'Bakary', 'Fatoumata', 'Mamadou', 'Awa', 'Ousmane', 'Rokia', 'Adama', 'Hawa', 'Souleymane',
            'Oumou', 'Lassana', 'Djénéba', 'Boubacar', 'Salimata', 'Modibo', 'Assitan', 'Cheick', 'Nana', 'Drissa',
            'Coumba', 'Fodé', 'Ramata', 'Youssouf', 'Maimouna', 'Lansana', 'Korotoumou', 'Siaka', 'Néné', 'Brahima',
            'Dado', 'Sékou', 'Mah', 'Abdoul', 'Binta', 'Samba', 'Djeneba', 'Aliou', 'Kady'
        ];

        $lieux = [
            'Abidjan', 'Bouaké', 'Yamoussoukro', 'San Pedro', 'Korhogo', 'Daloa', 'Man', 'Gagnoa', 'Divo', 'Abengourou'
        ];

        // Obtenir le prochain numéro de matricule disponible
        $lastMatricule = Inscription::where('matricule', 'like', 'ETU2025%')
            ->orderBy('matricule', 'desc')
            ->first();

        $matriculeCounter = 1;
        if ($lastMatricule) {
            $lastNumber = (int) substr($lastMatricule->matricule, -3);
            $matriculeCounter = $lastNumber + 1;
        }

        $etudiantsUtilises = [];

        foreach ($filieres as $filiere) {
            foreach ($niveaux as $niveau) {
                for ($i = 1; $i <= 15; $i++) {
                    // Générer un étudiant unique
                    do {
                        $nomIndex = array_rand($noms);
                        $prenomIndex = array_rand($prenoms);
                        $etudiantKey = $noms[$nomIndex] . '_' . $prenoms[$prenomIndex];
                    } while (in_array($etudiantKey, $etudiantsUtilises));

                    $etudiantsUtilises[] = $etudiantKey;

                    // Générer un matricule unique
                    do {
                        $matricule = 'ETU2025' . str_pad($matriculeCounter, 3, '0', STR_PAD_LEFT);
                        $matriculeCounter++;
                    } while (Inscription::where('matricule', $matricule)->exists());

                    Inscription::create([
                        'matricule' => $matricule,
                        'nom' => $noms[$nomIndex],
                        'prenom' => $prenoms[$prenomIndex],
                        'date_naissance' => '200' . rand(0, 5) . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                        'lieu_naissance' => $lieux[rand(0, count($lieux) - 1)],
                        'filiere_id' => $filiere->id,
                        'niveau_id' => $niveau->id,
                        'telephone_parent' => '0' . rand(100000000, 999999999),
                        'handicap' => rand(0, 10) == 0,
                        'boursier' => rand(0, 4) == 0,
                        'annee_academique_id' => $anneeAcademique->id
                    ]);
                }
            }
        }
    }
}
