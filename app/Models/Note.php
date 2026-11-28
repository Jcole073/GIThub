<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder visibles()
 */
class Note extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'rendement_id', 'note', 'description'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function rendement()
    {
        return $this->belongsTo(Rendement::class);
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class);
    }

    public function scopeVisibles($query)
    {
        return $query->whereHas('evenement', fn ($q) => $q->whereNotNull('publie_le'));
    }

    protected static function booted(): void
    {
        static::created(fn (Note $n) => self::journaliser($n, null));

        static::updated(function (Note $n) {
            if ($n->wasChanged('note')) {
                self::journaliser($n, $n->getOriginal('note'));
            }
        });

        static::deleted(fn (Note $n) => self::journaliser($n, $n->note, true));
    }

    private static function journaliser(Note $note, $ancienne, bool $suppression = false): void
    {
        // Avant publication, rien à tracer : l'événement est encore un brouillon
        $publie = Evenement::whereKey($note->evenement_id)->whereNotNull('publie_le')->exists();
        if (! $publie) {
            return;
        }

        $nouvelle = $suppression ? null : $note->note;

        if ($ancienne === null && $nouvelle === null) {
            return;
        }
        // Même valeur écrite autrement (« 12 » contre « 12.00 ») : pas une correction
        if ($ancienne !== null && $nouvelle !== null && abs((float) $ancienne - (float) $nouvelle) < 0.0001) {
            return;
        }

        NoteCorrection::create([
            'note_id' => $suppression ? null : $note->id,
            'evenement_id' => $note->evenement_id,
            'eleve_id' => $note->user_id,
            'auteur_id' => auth()->id(),
            'ancienne_note' => $ancienne,
            'nouvelle_note' => $nouvelle,
        ]);
    }
}
