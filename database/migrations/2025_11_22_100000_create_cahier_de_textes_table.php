<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cahier_de_textes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enseignant_id')->constrained('enseignants')->onDelete('cascade');
            $table->foreignId('matiere_id')->nullable()->constrained('matieres')->nullOnDelete();
            $table->date('date_seance')->nullable();
            $table->string('titre');
            $table->text('contenu')->nullable();
            $table->text('devoirs')->nullable();
            $table->json('ressources')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('cahier_de_textes');
    }
};
