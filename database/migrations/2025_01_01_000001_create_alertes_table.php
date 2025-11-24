<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('alertes', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['retard_paiement', 'note_faible', 'absence']);
            $table->string('titre');
            $table->text('message');
            $table->foreignId('inscription_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('paiement_id')->nullable()->constrained()->onDelete('cascade');
            $table->boolean('lu')->default(false);
            $table->enum('priorite', ['basse', 'moyenne', 'haute'])->default('moyenne');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('alertes');
    }
};