<?php
// database/migrations/xxxx_xx_xx_xxxxxx_update_paiements_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePaiementsTable extends Migration
{
    public function up()
    {
        Schema::table('paiements', function (Blueprint $table) {
            // Supprimer les anciennes colonnes si elles existent
            if (Schema::hasColumn('paiements', 'montant_paye')) {
                $table->dropColumn('montant_paye');
            }
            if (Schema::hasColumn('paiements', 'statut')) {
                $table->dropColumn('statut');
            }

            // Ajouter les colonnes correctes selon votre modèle initial
            if (!Schema::hasColumn('paiements', 'montant')) {
                $table->decimal('montant', 10, 2)->after('inscription_id');
            }
            if (!Schema::hasColumn('paiements', 'date_paiement')) {
                $table->date('date_paiement')->after('montant');
            }
            if (!Schema::hasColumn('paiements', 'mode_paiement')) {
                $table->string('mode_paiement')->after('date_paiement');
            }
        });
    }

    public function down()
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropColumn(['montant', 'date_paiement', 'mode_paiement']);
        });
    }
}