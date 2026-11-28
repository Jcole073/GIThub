<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReactionController extends Controller
{
    public function post(Request $request, Post $post)
    {
        Gate::authorize('view', $post);

        return $this->reagir($request, $post);
    }

    public function comment(Request $request, Comment $comment)
    {
        Gate::authorize('view', $comment);

        return $this->reagir($request, $comment);
    }

    private function reagir(Request $request, $cible)
    {
        // Seules deux valeurs sont acceptées : n'importe quel autre nombre est refusé
        $data = $request->validate(['value' => ['required', 'integer', 'in:1,-1']]);
        $valeur = (int) $data['value'];
        $userId = $request->user()->id;

        $existante = $cible->reactions()->where('user_id', $userId)->first();

        if ($existante && (int) $existante->value === $valeur) {
            $existante->delete();                 // re-cliquer sur le même bouton retire le vote
        } else {
            $cible->reactions()->updateOrCreate(  // sinon : crée le vote, ou change j'aime en je n'aime pas
                ['user_id' => $userId],
                ['value' => $valeur]
            );
        }

        return back();
    }
}
