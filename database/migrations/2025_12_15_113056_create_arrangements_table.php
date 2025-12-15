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
            $table->unsignedBigInteger('id_partition');
            $table->unsignedBigInteger('id_instrument');
            $table->string('nom', 100);
            $table->timestamps();

            $table->foreign('id_partition')->references('id')->on('partition')->onDelete('cascade');
            $table->foreign('id_instrument')->references('id')->on('instrument')->onDelete('cascade');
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
