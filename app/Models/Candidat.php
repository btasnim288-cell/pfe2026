<?php

namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword as CanResetPasswordTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Candidat extends Authenticatable implements CanResetPassword
{
    use Notifiable, CanResetPasswordTrait;

    protected $table = 'candidat';
    public $timestamps = false;
    protected $primaryKey = 'ID';

    protected $fillable = [
        'user_id', 'Nom', 'Prenom', 'Email', 'Telephone',
        'Ville', 'Niveau_Etude', 'Experience_Annees',
        'Competences', 'Score_CV', 'contrat', 'remote',
        'cv_path', 'cv_nom', 'profile_completed', 'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['profile_completed' => 'boolean'];
    }

    public function getNomCompletAttribute(): string
    {
        return $this->Prenom . ' ' . $this->Nom;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->Email ?? '';
    }

    public function routeNotificationForMail(): string
    {
        return $this->Email ?? '';
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new \App\Notifications\CandidatResetPassword($token));
    }
}