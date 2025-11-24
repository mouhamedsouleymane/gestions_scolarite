<?php
// database/migrations/2025_09_22_011205_create_filieres_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Vérifier si la table n'existe pas déjà
        if (!Schema::hasTable('filieres')) {
            Schema::create('filieres', function (Blueprint $table) {
                $table->id();
                $table->string('nom')->unique();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('filieres');
    }
};