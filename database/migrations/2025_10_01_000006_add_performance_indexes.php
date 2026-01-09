<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasIndex('inscriptions', 'inscriptions_annee_academique_id_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index('annee_academique_id');
            });
        }
        
        if (!Schema::hasIndex('inscriptions', 'inscriptions_boursier_index')) {
            Schema::table('inscriptions', function (Blueprint $table) {
                $table->index('boursier');
            });
        }

        if (!Schema::hasIndex('notes', 'notes_inscription_id_semestre_id_index')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->index(['inscription_id', 'semestre_id']);
            });
        }
        
        if (!Schema::hasIndex('notes', 'notes_moyenne_index')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->index('moyenne');
            });
        }

        if (!Schema::hasIndex('paiements', 'paiements_inscription_id_index')) {
            Schema::table('paiements', function (Blueprint $table) {
                $table->index('inscription_id');
            });
        }
        
        if (!Schema::hasIndex('paiements', 'paiements_statut_index')) {
            Schema::table('paiements', function (Blueprint $table) {
                $table->index('statut');
            });
        }
    }

    public function down(): void
    {
        Schema::table('inscriptions', function (Blueprint $table) {
            $table->dropIndex(['filiere_id', 'niveau_id']);
            $table->dropIndex(['annee_academique_id']);
            $table->dropIndex(['boursier']);
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->dropIndex(['inscription_id', 'semestre_id']);
            $table->dropIndex(['filiere_id', 'niveau_id', 'semestre_id']);
            $table->dropIndex(['moyenne']);
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->dropIndex(['inscription_id']);
            $table->dropIndex(['statut']);
        });
    }
};