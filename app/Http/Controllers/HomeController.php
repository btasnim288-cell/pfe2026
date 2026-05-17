<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Candidat;
use App\Models\Employeur;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'offres'    => Offre::where('statut_admin', 'approuvee')->count(),
            'candidats' => Candidat::count(),
            'employeurs'=> Employeur::count(),
            'taux'      => '94%',
        ];

        return view('welcome', compact('stats'));
    }
}