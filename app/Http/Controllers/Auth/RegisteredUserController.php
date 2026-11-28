<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'surname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'matricule' => ['required', 'string', 'max:8', 'unique:'.User::class],
            'telephone' => ['nullable', 'string', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'department' => ['nullable', 'string', 'max:100'],
            // Vérifie le CONTENU réel du fichier (pas seulement son extension), 2 Mo max
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Nom de fichier généré par Laravel (aléatoire), jamais le nom envoyé par l'utilisateur
        $photo = $request->hasFile('photo')
            ? $request->file('photo')->store('photos', 'public')
            : null;

        // Liste explicite de champs : 'statut' et 'email_verified_at' n'y figurent PAS.
        // Le statut prend la valeur par défaut de la migration ('user').
        $user = User::create([
            'name' => $validated['name'],
            'surname' => $validated['surname'],
            'email' => $validated['email'],
            'matricule' => $validated['matricule'],
            'telephone' => $validated['telephone'] ?? null,
            'department' => $validated['department'] ?? null,
            'photo' => $photo,
            'password' => Hash::make($validated['password']),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
