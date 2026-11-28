<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecu extends Model
{
    protected $table = 'ecus';

    protected $fillable = ['ue_id', 'intitule', 'heures_cours', 'heures_tp', 'heures_tpe', 'poids'];

    public function ue()
    {
        return $this->belongsTo(Ue::class);
    }

    // Cours + TP + TPE
    public function getVolumeAttribute(): int
    {
        return $this->heures_cours + $this->heures_tp + $this->heures_tpe;
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class);
    }
}
