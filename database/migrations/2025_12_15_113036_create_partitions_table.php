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
        Schema::create('partition', function (Blueprint $table) {
            $table->id();

            $table->foreignId('id_createur')->constrained('users');

            $table->string('nom', 100);
            $table->string('categorie', 100);

            $table->text('description')->nullable(); // Utiliser TEXT ou VARCHAR(500)
            $table->string('fichier_musicxml', 255)->nullable(); // Chemin du fichier (Non nullable si obligatoire)
            $table->string('fichier_pdf', 255)->nullable();       // PDF

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('partition');
    }
};
