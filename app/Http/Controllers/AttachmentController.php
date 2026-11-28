<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AttachmentController extends Controller
{
    public function show(Attachment $attachment)
    {
        Gate::authorize('view', $attachment->attachable);

        $inline = $attachment->isImage() || $attachment->mime === 'application/pdf';

        // Nettoie le nom pour l'en-tête HTTP (retire guillemets et retours à la ligne)
        $safeName = str_replace(['"', "\r", "\n", '\\'], '', $attachment->original_name);

        return Storage::disk('attachments')->response(
            $attachment->path,
            $safeName,
            [
                'X-Content-Type-Options' => 'nosniff',
                'Content-Type' => $attachment->mime,
                'Content-Disposition' => ($inline ? 'inline' : 'attachment').'; filename="'.$safeName.'"',
            ]
        );
    }

    public function destroy(Attachment $attachment)
    {
        Gate::authorize('update', $attachment->attachable);

        Storage::disk('attachments')->delete($attachment->path);
        $attachment->delete();

        return back()->with('status', 'Fichier supprimé.');
    }
}
