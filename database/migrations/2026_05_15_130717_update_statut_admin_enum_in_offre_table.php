<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE offre 
            MODIFY COLUMN statut_admin ENUM('en_attente', 'approuvee', 'rejetee', 'archivee') 
            NOT NULL DEFAULT 'en_attente'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE offre 
            MODIFY COLUMN statut_admin ENUM('en_attente', 'approuvee', 'archivee') 
            NOT NULL DEFAULT 'en_attente'
        ");
    }
};