<?php

namespace App\Models;

use App\Models\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasAttachments;
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'respo_id',
    ];

    public function respo()
    {
        return $this->belongsTo(Respo::class);
    }
}
