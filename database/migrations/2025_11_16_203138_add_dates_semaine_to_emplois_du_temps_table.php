<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('emplois_du_temps', function (Blueprint $table) {
            $table->date('date_debut_semaine')->nullable()->after('salle');
            $table->date('date_fin_semaine')->nullable()->after('date_debut_semaine');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('emplois_du_temps', function (Blueprint $table) {
            $table->dropColumn(['date_debut_semaine', 'date_fin_semaine']);
        });
    }
};
