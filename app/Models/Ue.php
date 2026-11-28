<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ue extends Model
{
    protected $table = 'ues';

    protected $fillable = ['code', 'intitule', 'categorie', 'semestre', 'credits'];

    public function ecus()
    {
        return $this->hasMany(Ecu::class);
    }

    // Volume horaire total de l'UE (CTT)
    public function getVolumeAttribute(): int
    {
        return (int) $this->ecus->sum(fn ($e) => $e->volume);
    }
}
