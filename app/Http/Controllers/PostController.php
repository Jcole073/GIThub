<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\AttachmentUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Post::class);

        $posts = Post::with('user', 'attachments')
            ->withCount('comments')
            ->withReactions($request->user()->id)
            ->latest()->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function show(Request $request, Post $post)
    {
        Gate::authorize('view', $post);

        $post->load('user', 'attachments');
        $post->loadCount([
            'reactions as likes_count' => fn ($q) => $q->where('value', 1),
            'reactions as dislikes_count' => fn ($q) => $q->where('value', -1),
        ]);
        $post->loadSum(['reactions as my_reaction' => fn ($q) => $q->where('user_id', $request->user()->id)], 'value');

        $comments = $post->comments()->with('user')
            ->withReactions($request->user()->id)->oldest()->get();

        return view('posts.show', compact('post', 'comments'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Post::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:3000'],
            ...AttachmentUploader::rules(),
        ]);

        $post = new Post(Arr::except($validated, ['files', 'remove_attachments']));
        $post->user_id = $request->user()->id;
        $post->save();

        app(AttachmentUploader::class)->sync($request, $post);

        return redirect()->route('posts.show', $post)->with('status', 'Publication ajoutée.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        $post->load('attachments');

        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
            ...AttachmentUploader::rules(),
        ]);

        $uploader = app(AttachmentUploader::class);

        if ($uploader->exceedsLimit($request, $post)) {
            return back()->withInput()->withErrors(['files' => 'Maximum 5 pièces jointes au total.']);
        }

        $post->update(Arr::except($validated, ['files', 'remove_attachments']));
        $uploader->sync($request, $post);

        return redirect()->route('posts.show', $post)->with('status', 'Publication modifiée.');
    }
}
