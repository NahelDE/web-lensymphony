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
        Schema::create('arrangement', function (Blueprint $table) {
            $table->id();

            $table->string('nom', 100);

            $table->text('description')->nullable();
            $table->string('fichier_audio', 255)->nullable(); // Le fichier audio n'est pas obligatoire dès la création
            $table->foreignId('id_partition')->constrained('partition')->onDelete('cascade');
            $table->foreignId('id_arrangeur')->constrained('users')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arrangement');
    }
};
