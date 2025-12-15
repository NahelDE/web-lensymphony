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
        Schema::create('commentaire', function (Blueprint $table) {
            $table->id();

            // Clés étrangères
            $table->foreignId('id_user')->constrained('users');
            $table->foreignId('id_arrangement')->constrained('arrangement');

            // CHAMPS MANQUANTS DANS VOTRE BASE DE DONNÉES (À AJOUTER OU VÉRIFIER) :
            $table->string('titre', 100); // Le champ qui cause l'erreur
            $table->text('contenu');
            $table->float('note', 2, 1); // DECIMAL(2, 1) pour les notes de 0.0 à 5.0

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commentaire');
    }
};
