<?php

// app/Models/Concerns/HasAttachments.php

namespace App\Models\Concerns;

use App\Models\Attachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Storage;

/** @mixin Model */
trait HasAttachments
{
    public function attachments()
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }

    public const MAX_FILES = 5;

    public static function rules(): array
    {
        return [
            'files' => ['nullable', 'array', 'max:'.self::MAX_FILES],
            'files.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx,ppt,pptx,xls,xlsx,txt'],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer'],
        ];
    }

    // Vrai si le total (existants - retirés + nouveaux) dépasse la limite
    public function exceedsLimit(Request $request, Model $parent): bool
    {
        $remove = $request->input('remove_attachments', []);
        $remaining = $parent->attachments()->whereNotIn('id', $remove)->count();

        return $remaining + count($request->file('files', [])) > self::MAX_FILES;
    }

    public function sync(Request $request, Model $parent): void
    {
        // On passe par la relation du parent : impossible de supprimer le fichier d'un autre élément
        $ids = $request->input('remove_attachments', []);
        foreach ($parent->attachments()->whereIn('id', $ids)->get() as $a) {
            Storage::disk('attachments')->delete($a->path);
            $a->delete();
        }

        if ($request->hasFile('files')) {
            $this->store($parent, $request->file('files'), $request->user()->id);
        }
    }

    // Supprime les fichiers du disque quand le parent est supprimé
    protected static function bootHasAttachments(): void
    {
        static::deleting(function ($model) {
            foreach ($model->attachments as $a) {
                Storage::disk('attachments')->delete($a->path);
                $a->delete();
            }
        });
    }
}
