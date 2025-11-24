<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->decimal('montant_a_payer', 10, 2)->after('inscription_id');
            $table->decimal('montant_paye', 10, 2)->default(0)->after('montant_a_payer');
            $table->decimal('montant_restant', 10, 2)->default(0)->after('montant_paye');
            $table->enum('statut', ['en_attente', 'partiel', 'complet'])->default('en_attente')->after('mode_paiement');
            
            $table->dropColumn('montant');
        });
    }

    public function down()
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->decimal('montant', 10, 2)->after('inscription_id');
            $table->dropColumn(['montant_a_payer', 'montant_paye', 'montant_restant', 'statut']);
        });
    }
};