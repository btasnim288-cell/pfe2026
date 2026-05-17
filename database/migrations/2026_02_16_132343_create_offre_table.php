<?php

// ============================================================
// FICHIER: database/migrations/2024_01_01_000002_create_offre_table.php
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('offre', function (Blueprint $table) {
            $table->id('ID');

            // Clé étrangère vers companies
            $table->unsignedBigInteger('Entreprise_ID');
            $table->foreign('Entreprise_ID')
                  ->references('id')
                  ->on('companies')
                  ->onDelete('cascade');

            $table->string('Titre_Poste');
            $table->string('Ville');
            $table->text('Competences_Requises');   // stocké en CSV : "PHP, Laravel, Vue"
            $table->integer('Experience_Min')->default(0);
            $table->integer('Salaire_Estime')->nullable();

            // Pas de timestamps (public $timestamps = false dans le Model)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('offre');
    }
};
