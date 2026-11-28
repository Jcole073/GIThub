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
        Schema::create('ecus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ue_id')->constrained('ues')->cascadeOnDelete();
            $table->string('intitule');
            $table->unsignedSmallInteger('heures_cours')->default(0);  // CT/TD
            $table->unsignedSmallInteger('heures_tp')->default(0);
            $table->unsignedSmallInteger('heures_tpe')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ecus');
    }
};
