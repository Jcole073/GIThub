<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NoteCorrection extends Model
{
    public const UPDATED_AT = null;   // le journal ne se modifie jamais

    protected $fillable = [
        'note_id', 'evenement_id', 'eleve_id', 'auteur_id', 'ancienne_note', 'nouvelle_note',
    ];

    public function eleve()
    {
        return $this->belongsTo(User::class, 'eleve_id');
    }

    public function auteur()
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }
}
