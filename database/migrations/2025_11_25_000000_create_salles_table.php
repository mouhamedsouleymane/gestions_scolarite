<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('salles', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->enum('type', ['classe', 'amphi', 'labo'])->default('classe');
            $table->unsignedInteger('capacite')->nullable();
            $table->string('localisation')->nullable();
            $table->json('ressources')->nullable();
            $table->text('commentaires')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};
