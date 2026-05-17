<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notifications';

    protected $fillable = [
        'employeur_id',
        'candidat_id',  // ✅ AJOUTEZ
        'offre_id',
        'message',
        'lu',
    ];

    public function offre()
    {
        return $this->belongsTo(Offre::class, 'offre_id', 'ID');
    }

    public function employeur()
    {
        return $this->belongsTo(Entreprise::class, 'employeur_id', 'Entreprise_ID');
    }
}