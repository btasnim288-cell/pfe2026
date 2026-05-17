<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offre extends Model
{
    protected $table = 'offre';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = [
        'Entreprise_ID',
        'Titre_Poste',
        'Ville',
        'Competences_Requises',
        'Experience_Min',
        'Salaire_Estime',
        'statut_admin',       // ✅ AJOUTÉ — sans ça, Laravel ignorait cette valeur au create()
    ];

    public function getCompetencesArrayAttribute(): array
    {
        if (empty($this->Competences_Requises)) {
            return [];
        }
        return array_map('trim', explode(',', $this->Competences_Requises));
    }

    public function employeur()
    {
        return $this->belongsTo(Employeur::class, 'Entreprise_ID', 'ID');
    }

    public function candidatures()
    {
        return $this->hasMany(Candidature::class, 'offre_id', 'ID');
    }

    public function entreprise()
    {
        return $this->belongsTo(\App\Models\Employeur::class, 'Entreprise_ID', 'ID');
    }
}
