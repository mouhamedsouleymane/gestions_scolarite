<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('paiements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscription_id')->constrained()->onDelete('cascade');
            $table->enum('type_frais', ['inscription', 'scolarite', 'examen', 'divers']);
            $table->decimal('montant', 10, 2); // Montant total attendu
            $table->decimal('montant_paye', 10, 2)->default(0); // Montant effectivement payé
            $table->date('date_paiement');
            $table->enum('mode_paiement', ['espèces', 'chèque', 'virement', 'mobile']);
            $table->string('reference')->nullable(); // Numéro de chèque, référence virement, etc.
            $table->enum('statut', ['partiel', 'complet', 'annulé'])->default('partiel');
            $table->text('description')->nullable();
            $table->timestamps();

            // Index pour les recherches
            $table->index(['inscription_id', 'date_paiement']);
            $table->index('statut');
            $table->index('type_frais');
        });
    }

    public function down()
    {
        Schema::dropIfExists('paiements');
    }
};