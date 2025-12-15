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
            $table->unsignedBigInteger('id_arrangement');
            $table->unsignedBigInteger('id_instrument');
            $table->integer('numero_piste');
            $table->timestamps();

            $table->primary(['id_arrangement', 'id_instrument']);
            $table->foreign('id_arrangement')->references('id')->on('arrangement')->onDelete('cascade');
            $table->foreign('id_instrument')->references('id')->on('instrument')->onDelete('cascade');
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
