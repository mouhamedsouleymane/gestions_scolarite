<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_notes_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {

        Schema::dropIfExists('notes');

        Schema::create('notes', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('inscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('matiere_id')->constrained()->onDelete('cascade');
            $table->foreignId('semestre_id')->constrained()->onDelete('cascade');
            $table->foreignId('niveau_id')->constrained()->onDelete('cascade');
            $table->foreignId('filiere_id')->constrained()->onDelete('cascade');
            $table->foreignId('annee_academique_id')->constrained()->onDelete('cascade');

            // Données de la note
            $table->decimal('note_evaluation', 4, 2)->nullable();
            $table->decimal('note_examen', 4, 2)->nullable();
            $table->decimal('moyenne', 4, 2)->nullable();
            $table->decimal('coefficient', 3, 1)->default(1);
            $table->text('appreciation')->nullable();
            $table->enum('statut', ['saisie', 'valide', 'publie'])->default('saisie');

            // Contrainte d'unicité : un étudiant ne peut avoir qu'une note par matière et semestre
            $table->unique(['inscription_id', 'matiere_id', 'semestre_id']);

            $table->index(['filiere_id', 'niveau_id', 'semestre_id']);
            $table->index(['inscription_id', 'semestre_id']);
            $table->index('statut');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notes');
    }
};
