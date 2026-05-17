<?php
namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class NotificationController extends Controller
{
    public function index()
    {
        $candidat   = Auth::guard('candidat')->user();
        $candidatId = $candidat->ID ?? $candidat->id;

        $notifications = DB::table('notifications')
            ->where('candidat_id', $candidatId)
            ->orderByDesc('created_at')
            ->get();

        DB::table('notifications')
            ->where('candidat_id', $candidatId)
            ->where('lu', 0)
            ->update(['lu' => 1]);

        $candidatures = DB::table('candidature')
                            ->join('offre', 'candidature.offre_id', '=', 'offre.ID')
                            ->where('candidature.candidat_id', $candidatId)
                            ->whereIn('candidature.statut', ['accepte', 'refuse'])
                            ->select('candidature.statut', 'candidature.Date_Candidature', 'offre.Titre_Poste')
                            ->orderByDesc('candidature.Date_Candidature')
                            ->get();

        return view('candidat.notifications.index', compact('notifications', 'candidatures'));
    }
}