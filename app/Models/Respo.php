<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Respo extends User
{
    use HasFactory;

    protected $fillable = [
        'poste',
        'user_id',
    ];

    public function annonces()
    {
        return $this->hasMany(Annonce::class);
    }

    public function evenement()
    {
        return $this->hasMany(Evenement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
