<?php

// ============================================================
// FICHIER: database/migrations/2024_01_01_000001_create_companies_table.php
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();

            // Identification
            $table->string('name');                          // Raison sociale
            $table->string('email')->unique();               // Email (identifiant)
            $table->string('password');

            // Infos entreprise
            $table->string('sector')->nullable();
            $table->string('country')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();
            $table->string('siret')->nullable();
            $table->text('description')->nullable();         // Stocke aussi le contact
            $table->string('logo')->nullable();
            $table->enum('size', ['1-10','11-50','51-200','201-500','500+'])->nullable();

            // Statut & Auth
            $table->enum('status', ['active','inactive','pending'])->default('active');
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            // Tracking
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
