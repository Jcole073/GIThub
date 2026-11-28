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
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->morphs('attachable');                 // attachable_id + attachable_type
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('original_name');              // nom affiché (jamais utilisé comme chemin)
            $table->string('path');                       // nom aléatoire généré par Laravel
            $table->string('mime', 100);
            $table->unsignedBigInteger('size');           // octets
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
