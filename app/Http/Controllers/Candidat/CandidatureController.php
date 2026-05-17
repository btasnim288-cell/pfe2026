<?php
namespace App\Http\Controllers\Candidat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CandidatureController extends Controller
{
    public function index()
    {
        $candidat   = Auth::guard('candidat')->user();
        $candidatId = $candidat->ID ?? $candidat->id;

        $candidatures = DB::table('candidature')
                            ->join('offre', 'candidature.offre_id', '=', 'offre.ID')
                            ->leftJoin('employeur', 'candidature.employeur_id', '=', 'employeur.ID')
                            ->where('candidature.candidat_id', $candidatId)
                            ->select(
                                'candidature.id',
                                'candidature.statut',
                                'candidature.score',
                                'candidature.created_at',
                                'offre.Titre_Poste',
                                'offre.Ville as Offre_Ville',
                                'offre.Type_Contrat',
                                'employeur.Entreprise as Nom_Entreprise'
                            )
                            ->orderByDesc('candidature.created_at')
                            ->get();

        return view('candidat.candidatures.index', compact('candidatures'));
    }

    public function store(Request $request)
    {
        $candidat   = Auth::guard('candidat')->user();
        $candidatId = $candidat->ID ?? $candidat->id;

        $request->validate([
            'offre_id' => 'required|integer',  // ← supprimé lettre_motivation
        ]);

        $existe = DB::table('candidature')
                    ->where('candidat_id', $candidatId)
                    ->where('offre_id', $request->offre_id)
                    ->exists();

        if ($existe) {
            return response()->json(['success' => false, 'message' => 'Vous avez deja postule.'], 422);
        }

        $offre = DB::table('offre')->where('ID', $request->offre_id)->first();

        if (!$offre) {
            return response()->json(['success' => false, 'message' => 'Offre introuvable.'], 404);
        }

        DB::table('candidature')->insert([
            'candidat_id'      => $candidatId,
            'offre_id'         => $request->offre_id,
            'employeur_id'     => $offre->Entreprise_ID ?? null,
            // ← supprimé lettre_motivation
            'statut'           => 'en_attente',
            'score'            => null,
            'Date_Candidature' => now(),  // ← now() au lieu de null
            'created_at'       => now(),
            'updated_at'       => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Candidature envoyee !']);
    }
}