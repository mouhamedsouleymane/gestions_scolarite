<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('bulletins', function (Blueprint $table) {
            // Ajouter les colonnes manquantes
            $table->text('appreciation')->nullable()->after('moyenne');
            $table->enum('statut', ['brouillon', 'valide', 'publie', 'archive'])->default('brouillon')->after('appreciation');
            $table->integer('rang')->nullable()->after('statut');
            $table->integer('effectif_classe')->nullable()->after('rang');
            $table->decimal('moyenne_generale', 4, 2)->nullable()->after('effectif_classe');
        });
    }

    public function down()
    {
        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropColumn(['appreciation', 'statut', 'rang', 'effectif_classe', 'moyenne_generale']);
        });
    }
};