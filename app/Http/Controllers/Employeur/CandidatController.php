<?php
namespace App\Http\Controllers\Employeur;

use App\Http\Controllers\Controller;
use App\Models\Candidat;
use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CandidatController extends Controller
{
    private function eid(): int
    {
        return Auth::guard('employeur')->id();
    }

    public function index(Request $request)
    {
        $offres   = Offre::where('Entreprise_ID', $this->eid())->get();
        $offreIds = $offres->pluck('ID');

        $offreFiltre = $request->filled('offre_id')
            ? [(int)$request->offre_id]
            : $offreIds->toArray();

        $candidatIds = Candidature::whereIn('offre_id', $offreFiltre)
                            ->whereIn('statut', ['valide_admin', 'accepte', 'refuse'])
                            ->pluck('candidat_id')
                            ->unique();

        // ✅ Candidatures EN PREMIER (nécessaire pour le tri par score réel)
        $candidatures = Candidature::where('employeur_id', $this->eid())
                            ->whereIn('offre_id', $offreFiltre)
                            ->whereIn('statut', ['valide_admin', 'accepte', 'refuse'])
                            ->get()
                            ->keyBy('candidat_id');

        $query = Candidat::whereIn('ID', $candidatIds);

        if ($request->filled('score')) {
            match($request->score) {
                'high' => $query->where('Score_CV', '>=', 80),
                'mid'  => $query->whereBetween('Score_CV', [60, 79]),
                'low'  => $query->where('Score_CV', '<', 60),
                default => null,
            };
        }
        if ($request->filled('ville'))      $query->where('Ville', $request->ville);
        if ($request->filled('competence')) $query->where('Competences', 'like', '%'.$request->competence.'%');

        // ✅ Tri décroissant par le vrai score (candidatures.score)
        $candidats = $query->get()->sortByDesc(function ($candidat) use ($candidatures) {
            return $candidatures->get($candidat->ID)?->score ?? $candidat->Score_CV ?? 0;
        })->values();

        $villes = Candidat::whereIn('ID', $candidatIds)
                        ->select('Ville')->distinct()->orderBy('Ville')->pluck('Ville');

        $stats = [
            'total'      => $candidatIds->count(),
            'acceptes'   => Candidature::whereIn('offre_id', $offreFiltre)->where('statut', 'accepte')->count(),
            'refuses'    => Candidature::whereIn('offre_id', $offreFiltre)->where('statut', 'refuse')->count(),
            'en_attente' => Candidature::whereIn('offre_id', $offreFiltre)->where('statut', 'valide_admin')->count(),
            'moy'        => round(Candidat::whereIn('ID', $candidatIds)->avg('Score_CV') ?? 0),
        ];

        $offreActive = $request->filled('offre_id')
            ? $offres->firstWhere('ID', (int)$request->offre_id)
            : null;

        return view('employeur.candidats.index', compact(
            'candidats', 'villes', 'stats', 'candidatures', 'offres', 'offreActive'
        ));
    }

    public function accepter(Request $request, $candidatId)
    {
        Candidature::where([
            'candidat_id'  => $candidatId,
            'employeur_id' => $this->eid(),
            'offre_id'     => $request->offre_id,
        ])->update(['statut' => 'accepte', 'Date_Candidature' => now(), 'updated_at' => now()]);

        $offre = Offre::find($request->offre_id);
        DB::table('notifications')->insert([
            'candidat_id'  => (int) $candidatId,
            'employeur_id' => $this->eid(),
            'offre_id'     => (int) $request->offre_id,
            'message'      => '🎉 Votre candidature pour "' . $offre->Titre_Poste . '" a été acceptée.',
            'lu'           => 0,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()
            ->route('employeur.candidats.index', ['offre_id' => $request->offre_id])
            ->with('success', '✅ Candidat accepté !');
    }

    public function refuser(Request $request, $candidatId)
    {
        Candidature::where([
            'candidat_id'  => $candidatId,
            'employeur_id' => $this->eid(),
            'offre_id'     => $request->offre_id,
        ])->update(['statut' => 'refuse', 'Date_Candidature' => now(), 'updated_at' => now()]);

        $offre = Offre::find($request->offre_id);
        DB::table('notifications')->insert([
            'candidat_id'  => (int) $candidatId,
            'employeur_id' => $this->eid(),
            'offre_id'     => (int) $request->offre_id,
            'message'      => '❌ Votre candidature pour "' . $offre->Titre_Poste . '" n\'a pas été retenue.',
            'lu'           => 0,
            'created_at'   => now(),
            'updated_at'   => now(),
        ]);

        return redirect()
            ->route('employeur.candidats.index', ['offre_id' => $request->offre_id])
            ->with('success', '❌ Candidat refusé.');
    }
}
