<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Postulation extends Model
{
    protected $table    = 'postulation';
    protected $fillable = [
        'candidat_id', 'offre_id', 'score', 'statut', 'date_postulation',
    ];
    protected $casts = ['date_postulation' => 'datetime'];

    public function candidat()
    {
        return $this->belongsTo(Candidat::class, 'candidat_id', 'ID');
    }

    public function offre()
    {
        return $this->belongsTo(Offre::class, 'offre_id', 'ID');
    }
}