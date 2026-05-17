<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('postulation', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('candidat_id');
            $table->unsignedBigInteger('offre_id');
            $table->integer('score')->default(0);
            $table->enum('statut', ['en_attente', 'analyse', 'envoye', 'accepte', 'refuse'])
                  ->default('en_attente');
            $table->timestamp('date_postulation')->useCurrent();
            $table->timestamps();
            $table->unique(['candidat_id', 'offre_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('postulation');
    }
};