<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PromouvoirRespo extends Command
{
    protected $signature = 'respo:promouvoir {email}';

    protected $description = 'Donne le statut de responsable à un utilisateur existant';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Utilisateur introuvable.');

            return self::FAILURE;
        }

        // forceFill : 'statut' n'est volontairement pas dans $fillable
        $user->forceFill(['statut' => 'respo'])->save();

        // La fiche respos est indispensable pour publier des annonces (respo_id)
        $user->respo()->firstOrCreate([], ['poste' => 'Responsable']);

        $this->info("{$user->email} est maintenant responsable.");

        return self::SUCCESS;
    }
}
