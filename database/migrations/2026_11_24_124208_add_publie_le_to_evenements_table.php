<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evenements', function (Blueprint $table) {
            $table->timestamp('publie_le')->nullable()->after('pourcentage');
        });

        // Les événements qui ont déjà des notes saisies restent visibles, comme aujourd'hui
        DB::table('evenements')
            ->whereExists(fn ($q) => $q->select(DB::raw(1))->from('notes')
                ->whereColumn('notes.evenement_id', 'evenements.id')
                ->whereNotNull('notes.note'))
            ->update(['publie_le' => now()]);
    }

    public function down(): void
    {
        Schema::table('evenements', function (Blueprint $table) {
            $table->dropColumn('publie_le');
        });
    }
};
