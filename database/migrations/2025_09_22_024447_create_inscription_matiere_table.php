<?php
// database/migrations/2025_09_22_024447_create_inscription_matiere_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Vérifier si la table n'existe pas déjà avant de la créer
        if (!Schema::hasTable('inscription_matiere')) {
            Schema::create('inscription_matiere', function (Blueprint $table) {
                $table->id();
                $table->foreignId('inscription_id')->constrained()->onDelete('cascade');
                $table->foreignId('matiere_id')->constrained()->onDelete('cascade');
                $table->timestamps();

                // Clé unique pour éviter les doublons
                $table->unique(['inscription_id', 'matiere_id']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('inscription_matiere');
    }
};