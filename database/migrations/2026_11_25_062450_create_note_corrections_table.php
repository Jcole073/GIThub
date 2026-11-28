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
        Schema::create('note_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->nullable()->constrained('notes')->nullOnDelete();
            $table->foreignId('evenement_id')->constrained('evenements')->cascadeOnDelete();
            $table->foreignId('eleve_id')->nullable()->constrained('users')->nullOnDelete();   // à qui est la note
            $table->foreignId('auteur_id')->nullable()->constrained('users')->nullOnDelete();  // qui l'a corrigée
            $table->decimal('ancienne_note', 5, 2)->nullable();
            $table->decimal('nouvelle_note', 5, 2)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('note_corrections');
    }
};
