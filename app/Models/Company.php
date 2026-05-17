<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Company extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Le guard utilisé pour l'authentification
     */
    protected $guard = 'company';

    /**
     * Les attributs qui peuvent être assignés en masse
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
        'city',
        'postal_code',
        'country',
        'siret',
        'logo',
        'description',
        'website',
        'sector',
        'size',
        'status',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * Les attributs à cacher
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Les attributs à caster
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Relation avec les offres d'emploi
     */
    public function jobs()
    {
        return $this->hasMany(Job::class);
    }

    /**
     * Relation avec les candidats acceptés
     */
    public function acceptedCandidates()
    {
        return $this->belongsToMany(Candidate::class, 'company_candidate')
                    ->withPivot('job_id', 'status', 'score', 'sent_at', 'viewed_at', 'accepted_at')
                    ->withTimestamps();
    }

    /**
     * Vérifier si l'entreprise est active
     */
    public function isActive()
    {
        return $this->status === 'active';
    }

    /**
     * Obtenir le nombre d'offres actives
     */
    public function getActiveJobsCountAttribute()
    {
        return $this->jobs()->where('status', 'active')->count();
    }

    /**
     * Obtenir le nombre de candidats en attente
     */
    public function getPendingCandidatesCountAttribute()
    {
        return $this->acceptedCandidates()
                    ->wherePivot('status', 'pending')
                    ->count();
    }

    /**
     * Obtenir le nombre de candidats acceptés
     */
    public function getAcceptedCandidatesCountAttribute()
    {
        return $this->acceptedCandidates()
                    ->wherePivot('status', 'accepted')
                    ->count();
    }

    /**
     * Obtenir l'URL du logo
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo 
            ? asset('storage/' . $this->logo) 
            : asset('images/default-company-logo.png');
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeVerified($query)
    {
        return $query->whereNotNull('email_verified_at');
    }
}
