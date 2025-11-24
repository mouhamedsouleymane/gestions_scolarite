<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inscription_id')->constrained()->onDelete('cascade');
            $table->foreignId('semestre_id')->constrained();
            $table->json('notes'); // Format: {"matiere_id": note, ...}
            $table->decimal('moyenne', 4, 2); // Moyenne générale sur 20
            $table->timestamps();

            // Un étudiant ne peut avoir qu'un bulletin par semestre
            $table->unique(['inscription_id', 'semestre_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('bulletins');
    }
};