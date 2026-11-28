<?php

namespace Database\Seeders;

use App\Models\Respo;
use App\Models\User;
use Illuminate\Database\Seeder;

class RespoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'respo@example.test')->first();

        if ($user) {
            $r = Respo::firstOrNew(['user_id' => $user->id]);
            $r->poste = 'Responsable';
            $r->save();
        }
    }
}
