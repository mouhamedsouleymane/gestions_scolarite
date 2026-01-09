<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Vérifier et créer les index seulement s'ils n'existent pas
        
        // Index pour les inscriptions
        if (!$this->indexExists('inscriptions', 'inscriptions_nom_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index('nom');
            });
        }
        
        if (!$this->indexExists('inscriptions', 'inscriptions_prenom_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index('prenom');
            });
        }
        
        if (!$this->indexExists('inscriptions', 'inscriptions_matricule_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index('matricule');
            });
        }
        
        if (!$this->indexExists('inscriptions', 'inscriptions_filiere_id_niveau_id_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index(['filiere_id', 'niveau_id']);
            });
        }
        
        // Index pour les paiements
        if (!$this->indexExists('paiements', 'paiements_mode_paiement_index')) {
            Schema::table('paiements', function (Blueprint $table) {
                $table->index('mode_paiement');
            });
        }
        
        // Index pour les notes
        if (!$this->indexExists('notes', 'notes_inscription_id_semestre_id_index')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->index(['inscription_id', 'semestre_id']);
            });
        }
        
        // Index pour les enseignants
        if (!$this->indexExists('enseignants', 'enseignants_nom_index')) {
            Schema::table('enseignants', function (Blueprint $table) {
                $table->index('nom');
            });
        }
        
        if (!$this->indexExists('enseignants', 'enseignants_matiere_id_semestre_id_niveau_id_index')) {
            Schema::table('enseignants', function (Blueprint $table) {
                $table->index(['matiere_id', 'semestre_id', 'niveau_id']);
            });
        }
    }
    
    private function indexExists($table, $indexName)
    {
        $indexes = \DB::select("SHOW INDEX FROM {$table}");
        foreach ($indexes as $index) {
            if ($index->Key_name === $indexName) {
                return true;
            }
        }
        return false;
    }

    public function down()
    {
        // Supprimer les index créés
        try {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->dropIndex(['nom']);
                $table->dropIndex(['prenom']);
                $table->dropIndex(['matricule']);
                $table->dropIndex(['filiere_id', 'niveau_id']);
            });
        } catch (Exception $e) {}
        
        try {
            Schema::table('paiements', function (Blueprint $table) {
                $table->dropIndex(['mode_paiement']);
            });
        } catch (Exception $e) {}
        
        try {
            Schema::table('notes', function (Blueprint $table) {
                $table->dropIndex(['inscription_id', 'semestre_id']);
            });
        } catch (Exception $e) {}
        
        try {
            Schema::table('enseignants', function (Blueprint $table) {
                $table->dropIndex(['nom']);
                $table->dropIndex(['matiere_id', 'semestre_id', 'niveau_id']);
            });
        } catch (Exception $e) {}
    }
};