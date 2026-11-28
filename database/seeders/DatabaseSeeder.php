<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Comptes de test : uniquement en développement
        if (! app()->environment('local')) {
            return;
        }

        $respo = User::factory()->create([
            'name' => 'Responsable Test',
            'surname' => 'Test',
            'email' => 'respo@example.test',
        ]);
        $respo->forceFill(['statut' => 'respo'])->save();

        $etudiants = User::factory(5)->create();   // role = etudiant par défaut

        // Si tu as une table students liée à users :
        // foreach ($etudiants as $u) { Student::create(['user_id' => $u->id]); }
    }
}
