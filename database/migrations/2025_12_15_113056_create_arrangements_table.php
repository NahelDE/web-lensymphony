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

            $table->foreignId('partition_id')->constrained('partition')->onDelete('cascade');

            $table->foreignId('id_arrangeur')->constrained('users');

            $table->string('nom', 100);

            $table->text('description')->nullable();
            $table->string('fichier_audio', 255)->nullable(); // Le fichier audio n'est pas obligatoire dès la création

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
