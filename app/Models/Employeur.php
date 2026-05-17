<?php
namespace App\Models;



use App\Notifications\EmployeurResetPassword;
use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Contracts\Auth\CanResetPassword as CanResetPasswordContract;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employeur extends Authenticatable implements CanResetPasswordContract
{
    use Notifiable, CanResetPassword;

    protected $guard      = 'employeur';
    protected $table      = 'employeur';
    protected $primaryKey = 'ID';
    public    $timestamps = false;

    protected $fillable = [
        'Entreprise', 'Email', 'Telephone',
        'Secteur', 'Ville', 'password', 'remember_token',
    ];

    protected $hidden = ['password', 'remember_token'];
    protected $casts  = ['password' => 'hashed'];

    public function getAuthIdentifierName(): string
    {
        return 'ID';
    }

    public function getAuthPassword(): string
    {
        return $this->password;
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->Email ?? '';
    }

    // ✅ AJOUTÉ
    public function getEmailForVerification(): string
    {
        return $this->Email ?? '';
    }

    public function routeNotificationForMail(): string
    {
        return $this->Email ?? '';
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new EmployeurResetPassword($token));
    }

    public function offres()
    {
        return $this->hasMany(Offre::class, 'Entreprise_ID', 'ID');
    }
}