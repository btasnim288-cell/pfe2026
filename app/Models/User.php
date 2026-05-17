<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─── Relation ─────────────────────────────────────────
    // Un user a UN candidat
    public function candidat(): HasOne
    {
        return $this->hasOne(Candidat::class);
    }

    // ─── Helper ───────────────────────────────────────────
    // Vérifier si le profil est complété
    public function profileCompleted(): bool
    {
        return $this->candidat && $this->candidat->profile_completed;
    }

}


