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
            $table->unsignedBigInteger('id_createur');
            $table->string('nom', 100);
            $table->string('categorie', 100);
            $table->timestamps();

            $table->foreign('id_createur')->references('id')->on('users')->onDelete('cascade');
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
