<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Contenu français de l'e-mail de vérification.
        // Le lien signé et sa durée de validité restent ceux de Laravel.
        VerifyEmail::toMailUsing(function (object $notifiable, string $url): MailMessage {
            $nomComplet = trim(($notifiable->name ?? '').' '.($notifiable->surname ?? ''));
            $validite = config('auth.verification.expire', 60);

            return (new MailMessage)
                ->subject('Confirmez votre adresse e-mail - GIThub')
                ->greeting($nomComplet !== '' ? 'Bonjour '.$nomComplet.',' : 'Bonjour,')
                ->line('Merci pour votre inscription sur GIThub.')
                ->line('Cliquez sur le bouton ci-dessous pour vérifier votre adresse e-mail.')
                ->action('Vérifier mon adresse e-mail', $url)
                ->line("Ce lien est valable {$validite} minutes.")
                ->line("Si vous n'êtes pas à l'origine de cette inscription, aucune action n'est nécessaire.")
                ->salutation("L'équipe GIThub");
        });
    }
}
