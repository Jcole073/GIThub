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
        Schema::create('ues', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();      // « CLC 1501 »
            $table->string('intitule');
            $table->string('categorie', 30);           // fondamentale, specialite, methodologie, culture
            $table->unsignedTinyInteger('semestre')->default(5);
            $table->unsignedTinyInteger('credits');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ues');
    }
};
