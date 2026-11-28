<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class AttachmentUploader
{
    public const MAX_FILES = 5;

    /**
     * Règles de validation communes aux posts, annonces et événements.
     * Liste blanche : on autorise ce qu'on connaît, on refuse le reste.
     */
    public static function rules(): array
    {
        return [
            'files' => ['nullable', 'array', 'max:'.self::MAX_FILES],
            'files.*' => [
                'file',
                'max:10240', // 10 Mo par fichier
                'mimes:jpg,jpeg,png,webp,pdf,doc,docx,ppt,pptx,xls,xlsx,txt',
            ],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer'],
        ];
    }

    /**
     * Vrai si le total (existants - retirés + nouveaux) dépasse la limite.
     */
    public function exceedsLimit(Request $request, Model $parent): bool
    {
        $remove = $request->input('remove_attachments', []);
        $remaining = $parent->attachments()->whereNotIn('id', $remove)->count();

        return $remaining + count($request->file('files', [])) > self::MAX_FILES;
    }

    /**
     * Retire les fichiers cochés, puis enregistre les nouveaux.
     */
    public function sync(Request $request, Model $parent): void
    {
        // On passe par la relation du parent : impossible de supprimer
        // le fichier d'un autre élément en modifiant l'id dans le formulaire.
        $ids = $request->input('remove_attachments', []);

        foreach ($parent->attachments()->whereIn('id', $ids)->get() as $attachment) {
            Storage::disk('attachments')->delete($attachment->path);
            $attachment->delete();
        }

        if ($request->hasFile('files')) {
            $this->store($parent, $request->file('files'), $request->user()->id);
        }
    }

    public function store(Model $parent, array $files, int $userId): void
    {
        foreach ($files as $file) {
            /** @var UploadedFile $file */
            $path = $file->store('attachments', 'attachments'); // nom aléatoire généré par Laravel

            $parent->attachments()->create([
                'user_id' => $userId,
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'path' => $path,
                'mime' => $file->getMimeType(), // détecté par le contenu, pas par le client
                'size' => $file->getSize(),
            ]);
        }
    }
}
