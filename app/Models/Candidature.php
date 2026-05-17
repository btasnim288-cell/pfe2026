<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidature extends Model
{
    protected $table = 'candidature';
    public $incrementing = false;  // ← pas d'auto-increment
    protected $primaryKey = 'id';  // ← pas de clé primaire simple
    public $timestamps = true;

    protected $fillable = [
        'candidat_id',
        'offre_id',
        'employeur_id',
        'statut',
        'score',
        'Date_Candidature',
    ];

    protected $casts = [
        'Date_Candidature' => 'datetime',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class, 'offre_id', 'ID');
    }

    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id');
    }
}