<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'surname', 'matricule', 'statut', 'photo', 'telephone', 'department', 'password'])]
#[Hidden(['remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * URL publique de la photo de profil (disque local en développement, S3 en production).
     */
    public function photoUrl(): ?string
    {
        if (! $this->photo) {
            return null;
        }

        return Storage::disk('public')->url($this->photo);
    }

    public function rendement()
    {
        return $this->hasMany(Rendement::class);
    }

    public function note()
    {
        return $this->hasMany(Note::class);
    }

    public function estRespo(): bool
    {
        return $this->statut === 'respo';
    }

    public function respo()
    {
        return $this->hasOne(Respo::class);
    }
}
