<?php

use App\Http\Controllers\AnnonceController;
use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EspaceEleveController;
use App\Http\Controllers\EvenementController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReactionController;
use App\Http\Controllers\RendementController;
use Illuminate\Support\Facades\Route;

// Accueil : renvoie vers les annonces (le login s'impose si non connecté)
Route::redirect('/', '/annonces');

// Breeze redirige vers 'dashboard' après la connexion : on l'envoie sur les annonces
Route::get('/dashboard', fn () => redirect()->route('annonces.index'))
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // --- Compte (Breeze) : accessible pour corriger une adresse non vérifiée ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {

    // --- Espace de l'élève connecté : ses performances (pas d'identifiant dans l'URL) ---
    Route::get('/mon-espace', [EspaceEleveController::class, 'show'])->name('espace.show');

    // --- Annonces et événements (lecture pour tous, gestion réservée au responsable) ---
    Route::resource('annonces', AnnonceController::class);
    Route::resource('evenements', EvenementController::class);

    // --- Notes ---
    // L'élève consulte ses notes
    Route::get('/mes-notes', [NoteController::class, 'index'])->name('notes.index');
    // Le responsable saisit les notes d'un événement (liste élève + case de note)
    Route::get('/evenements/{evenement}/notes', [NoteController::class, 'edit'])
        ->name('evenements.notes.edit');
    Route::put('/evenements/{evenement}/notes', [NoteController::class, 'update'])
        ->name('evenements.notes.update');

    // --- Rendements (à ajuster selon ce que contient ta table) ---
    Route::resource('rendements', RendementController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy']);

    // --- Posts et commentaires ---
    Route::resource('posts', PostController::class);
    Route::resource('posts.comments', CommentController::class)
        ->shallow()
        ->only(['store', 'update', 'destroy']);

    // --- Posts et commentaires ---
    Route::post('/posts', [PostController::class, 'store'])
        ->middleware('throttle:10,1')->name('posts.store');
    Route::resource('posts', PostController::class)->except(['store']);

    Route::resource('posts.comments', CommentController::class)
        ->shallow()->only(['store', 'update', 'destroy']);

    Route::post('/posts/{post}/reaction', [ReactionController::class, 'post'])
        ->middleware('throttle:60,1')->name('posts.reaction');
    Route::post('/comments/{comment}/reaction', [ReactionController::class, 'comment'])
        ->middleware('throttle:60,1')->name('comments.reaction');

    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
    Route::delete('/attachments/{attachment}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');
    Route::post('/evenements/{evenement}/publier', [EvenementController::class, 'publier'])
        ->middleware('throttle:20,1')->name('evenements.publier');
    // --- Emploi du temps ---
    Route::resource('emploi-du-temps', PlanningController::class)
        ->parameters(['emploi-du-temps' => 'planning'])
        ->names('plannings')
        ->except(['show']);
    Route::post('/emploi-du-temps/{planning}/publier', [PlanningController::class, 'publier'])
        ->middleware('throttle:20,1')->name('plannings.publier');
});

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

// Envoi du formulaire de contact : route publique, limitée en fréquence.
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

// Routes de connexion, inscription, mot de passe oublié (Breeze)
require __DIR__.'/auth.php';
