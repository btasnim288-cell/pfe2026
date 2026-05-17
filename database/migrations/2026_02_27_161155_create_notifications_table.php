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
    Schema::create('notifications', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('employeur_id');
        $table->unsignedBigInteger('offre_id');
        $table->text('message');
        $table->boolean('lu')->default(false);
        $table->timestamps();
    });
}
};
