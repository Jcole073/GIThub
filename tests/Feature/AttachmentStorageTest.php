<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Services\AttachmentUploader;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttachmentStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_attachments_are_stored_on_the_attachments_disk(): void
    {
        Storage::fake('attachments');

        $user = User::factory()->create();
        $post = Post::factory()->create([
            'user_id' => $user->id,
            'title' => 'Annonce de test',
            'body' => 'Contenu de test',
        ]);
        $file = UploadedFile::fake()->create('devis.pdf', 100, 'application/pdf');

        (new AttachmentUploader)->store($post, [$file], $user->id);

        $attachment = $post->attachments()->firstOrFail();

        $this->assertStringStartsWith('attachments/', $attachment->path);
        Storage::disk('attachments')->assertExists($attachment->path);
    }
}
