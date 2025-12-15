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
        Schema::create('piste', function (Blueprint $table) {
            $table->foreignId('id_arrangement')->constrained('arrangement');
            $table->foreignId('id_instrument')->constrained('instrument');
            $table->integer('numero_piste');

            $table->primary(['id_arrangement', 'id_instrument']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('piste');
    }
};
