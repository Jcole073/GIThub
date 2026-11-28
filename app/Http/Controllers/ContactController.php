<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    /**
     * Envoie le message du formulaire de contact à l'adresse de contact du site.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nom' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'sujet' => ['required', 'string', 'max:150'],
            'contenu' => ['required', 'string', 'max:5000'],
        ]);

        // Adresse dédiée au formulaire, sinon l'expéditeur global du site.
        $destinataire = config('mail.contact_address') ?: config('mail.from.address');

        Mail::to($destinataire)
            ->send(new ContactMessage(
                nom: $validated['nom'],
                email: $validated['email'],
                sujet: $validated['sujet'],
                contenu: $validated['contenu'],
            ));

        return to_route('contact')->with('status', 'Votre message a bien été envoyé. Nous vous répondrons par e-mail.');
    }
}
