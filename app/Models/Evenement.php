<?php

namespace App\Models;

use App\Models\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasAttachments;
    use HasFactory;

    protected $fillable = ['titre', 'description', 'date', 'ecu_id', 'pourcentage'];

    protected $casts = ['date' => 'date', 'pourcentage' => 'float', 'publie_le' => 'datetime'];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function respo()
    {
        return $this->belongsTo(Respo::class);
    }

    // Total des pourcentages déjà attribués dans une matière (en ignorant éventuellement un événement)
    public static function totalPourcentage(int $ecuId, ?int $sauf = null): float
    {
        return (float) static::where('ecu_id', $ecuId)
            ->when($sauf, fn ($q) => $q->whereKeyNot($sauf))
            ->sum('pourcentage');
    }

    // Un événement est publié dès que ses notes le sont
    public function estPublie(): bool
    {
        return $this->publie_le !== null;
    }

    public function notes()
    {
        return $this->hasMany(Note::class);
    }

    public function ecu()
    {
        return $this->belongsTo(Ecu::class);
    }
}
