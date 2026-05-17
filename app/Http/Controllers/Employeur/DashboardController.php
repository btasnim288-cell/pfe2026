<?php

namespace App\Http\Controllers\Employeur;

use App\Http\Controllers\Controller;
use App\Models\Offre;
use App\Models\Candidature;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $employeur   = Auth::guard('employeur')->user();
        $employeurId = $employeur->ID;

        $offreIds = Offre::where('Entreprise_ID', $employeurId)->pluck('ID');

        $stats = [
            'offres_actives'    => Offre::where('Entreprise_ID', $employeurId)
                                        ->where('statut_admin', 'approuvee')
                                        ->count(),
            'candidats_matches' => Candidature::whereIn('offre_id', $offreIds)->count(),
            'en_attente'        => Candidature::whereIn('offre_id', $offreIds)
                                              ->where('statut', 'en_attente')->count(),
            'acceptes'          => Candidature::whereIn('offre_id', $offreIds)
                                              ->where('statut', 'accepte')->count(),
        ];

        $offresRecentes = Offre::where('Entreprise_ID', $employeurId)
                               ->orderByDesc('ID')
                               ->take(5)
                               ->get();

        return view('employeur.dashboard.index', compact('employeur', 'stats', 'offresRecentes'));
    }
}