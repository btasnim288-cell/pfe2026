<?php
// ═══════════════════════════════════════════════════════
// database/migrations/2024_01_01_000001_add_auth_columns_to_employeur.php
//
// IMPORTANT : Votre table employeur existe déjà.
// Cette migration ajoute uniquement les colonnes
// nécessaires à l'authentification Laravel.
// ═══════════════════════════════════════════════════════
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Si la table n'existe pas encore, la créer complète
        if (!Schema::hasTable('employeur')) {
            Schema::create('employeur', function (Blueprint $table) {
                $table->id('ID');
                $table->string('Entreprise', 100);
                $table->string('Email', 100)->unique();
                $table->integer('Telephone')->nullable();
                $table->string('Secteur', 100)->nullable();
                $table->string('Ville', 100)->nullable();
                $table->string('password');
                $table->rememberToken();
            });
            return;
        }

        // Table existe → ajouter seulement les colonnes manquantes
        Schema::table('employeur', function (Blueprint $table) {
            if (!Schema::hasColumn('employeur', 'password')) {
                $table->string('password')->after('Ville');
            }
            if (!Schema::hasColumn('employeur', 'remember_token')) {
                $table->rememberToken()->after('password');
            }
            // S'assurer que Email est unique pour l'auth
            if (!Schema::hasColumn('employeur', 'Email')) {
                $table->string('Email', 100)->unique()->after('Entreprise');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('employeur')) {
            Schema::table('employeur', function (Blueprint $table) {
                $table->dropColumnIfExists(['password', 'remember_token']);
            });
        }
    }
};
