<?php

namespace App\Models;

use App\Models\Concerns\HasAttachments;
use Illuminate\Database\Eloquent\Model;

class Planning extends Model
{
    use HasAttachments;

    // publie_le n'est PAS ici : seul le serveur le remplit
    protected $fillable = ['titre', 'semestre'];

    protected $casts = ['publie_le' => 'datetime'];

    public function estPublie(): bool
    {
        return $this->publie_le !== null;
    }
}
