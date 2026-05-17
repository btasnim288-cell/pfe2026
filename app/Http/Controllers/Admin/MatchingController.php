<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Offre;
use App\Models\Candidat;
use App\Models\Candidature;
use App\Models\Employeur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class MatchingController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_candidats'  => Candidat::count(),
            'total_offres'     => Offre::count(),
            'total_employeurs' => Employeur::count(),
            'total_matchings'  => Candidature::count(),
            'acceptes'         => Candidature::where('statut', 'accepte')->count(),
            'refuses'          => Candidature::where('statut', 'refuse')->count(),
            'en_attente'       => Candidature::where('statut', 'en_attente')->count(),
            'score_moyen'      => round(Candidature::avg('score') ?? 0),
        ];

        $topCandidats   = Candidat::orderByDesc('Score_CV')->take(5)->get();
        $offresRecentes = Offre::with('employeur')->orderByDesc('ID')->take(5)->get();
        $offres         = Offre::with('employeur')->orderByDesc('ID')->paginate(10);

        return view('admin.dashboard', compact('stats', 'topCandidats', 'offresRecentes', 'offres'));
    }

    public function index()
{
    $offres       = Offre::with('employeur')->where('statut_admin', 'approuvee')->orderByDesc('ID')->paginate(10);
    $toutesOffres = Offre::with('employeur')->where('statut_admin', 'approuvee')->orderByDesc('ID')->get();
    $employeurs   = Employeur::orderBy('Entreprise')->get();

    return view('admin.matching.index', compact('offres', 'toutesOffres', 'employeurs'));
}

    public function offresEnAttente()
    {
        $offres = Offre::with('employeur')->where('statut_admin', 'en_attente')->orderByDesc('ID')->get();
        return view('admin.offres.validation', compact('offres'));
    }

    public function validerOffre(Request $request, $id)
    {
        $offre = Offre::findOrFail($id);
        $offre->update(['statut_admin' => $request->statut_admin]);
        $message = $request->statut_admin === 'approuvee'
            ? 'Offre approuvee et visible aux candidats.'
            : 'Offre rejetee.';
        return redirect()->route('admin.offres.validation')->with('success', $message);
    }

    public function matcher(Request $request)
    {
        $offre       = Offre::findOrFail($request->offre_id);
        $candidatIds = Candidature::where('offre_id', $offre->ID)->pluck('candidat_id');
        $candidats   = Candidat::whereIn('ID', $candidatIds)->get();

        // ✅ Arrow function : $this capturé automatiquement
        $resultats = $candidats->map(fn($candidat) => [
                'candidat' => $candidat,
                'score'    => $this->calculerScore($candidat, $offre)
            ])
            ->filter(fn($r) => $r['score'] > 0)
            ->sortByDesc('score')
            ->values();

        session()->put('matching_resultats', $resultats);
        session()->put('matching_offre_id', $offre->ID);
        session()->save();

        return redirect()->route('admin.matching.resultats', $offre->ID);
    }

    public function resultats($offre_id)
    {
        $offre     = Offre::with('employeur')->findOrFail($offre_id);
        $resultats = session('matching_resultats', collect());

        if (empty($resultats) || count($resultats) === 0) {
            $candidatIds = Candidature::where('offre_id', $offre->ID)->pluck('candidat_id');

            // ✅ Arrow function : $this capturé automatiquement
            $resultats = Candidat::whereIn('ID', $candidatIds)->get()
                ->map(fn($c) => [
                    'candidat' => $c,
                    'score'    => $this->calculerScore($c, $offre)
                ])
                ->filter(fn($r) => $r['score'] > 0)
                ->sortByDesc('score')
                ->values();
        }

        return view('admin.matching.resultats', compact('offre', 'resultats'));
    }

    public function envoyer(Request $request)
    {
        $offre       = Offre::with('employeur')->findOrFail($request->offre_id);
        $candidatIds = $request->candidat_ids ?? [];

        // ✅ D'abord traiter les données, return à la fin
        foreach ($candidatIds as $candidatId) {
            $candidat = Candidat::find($candidatId);
            if (!$candidat) continue;

            $score = $this->calculerScore($candidat, $offre);

            DB::table('candidature')->updateOrInsert(
                [
                    'candidat_id' => (int)$candidatId,
                    'offre_id'    => (int)$offre->ID
                ],
                [
                    'employeur_id' => (int)$offre->Entreprise_ID,
                    'statut'       => 'valide_admin',
                    'score'        => $score,
                    'Date_Candidature'  => now(),
                    'updated_at'   => now(),
                ]
            );

            Candidat::where('ID', (int)$candidatId)->update(['Score_CV' => $score]);
        }

        // ✅ Notification à l'employeur
        try {
            \App\Models\Notification::create([
                'employeur_id' => $offre->Entreprise_ID,
                'offre_id'     => $offre->ID,
                'message'      => count($candidatIds) . ' candidat(s) matchés pour "' . $offre->Titre_Poste . '"',
                'lu'           => false,
            ]);
        } catch (\Exception $e) {}

        // ✅ Return à la fin
        return response()->json([
            'success'    => true,
            'entreprise' => $offre->employeur->Entreprise ?? 'l\'entreprise',
            'count'      => count($candidatIds),
        ]);
    }

    private function calculerScore(Candidat $candidat, Offre $offre): int
    {
        $score = 0;

        // ── 1. Score compétences via NLP (max 40 pts) ──
        if ($offre->Competences_Requises && $candidat->Competences) {
            try {
                $response = Http::timeout(30)
                    ->post('https://web-production-b61eb.up.railway.app/score-competences', [
                        'competences_candidat' => $candidat->Competences,
                        'competences_offre'    => $offre->Competences_Requises,
                    ]);

                if ($response->successful()) {
                    $score += $response->json()['score'];
                }
            } catch (\Exception $e) {
                $co      = array_map('trim', explode(',', strtolower($offre->Competences_Requises)));
                $cc      = array_map('trim', explode(',', strtolower($candidat->Competences)));
                $communs = array_intersect($co, $cc);
                $ratio   = count($co) > 0 ? count($communs) / count($co) : 0;
                $score  += $ratio * 40;
            }
        }

        // ── 2. Expérience (max 25 pts) ──
        if ($offre->Experience_Min !== null) {
            if ($candidat->Experience_Annees >= $offre->Experience_Min)
                $score += 25;
            elseif ($candidat->Experience_Annees >= ($offre->Experience_Min - 1))
                $score += 10;
        }

        // ── 3. Niveau d'étude (max 20 pts) ──
        $niveaux = [
            'Bac'              => 5,
            'Bac+2'            => 8,
            'Licence'          => 10,
            'Bac+3 (Licence)'  => 10,
            'Master'           => 15,
            'Bac+5 (Master)'   => 15,
            'Ingenieur'        => 20,
            'Bac+5 (Ingenieur)'=> 20,
        ];
        $score += $niveaux[$candidat->Niveau_Etude] ?? 0;

        // ── 4. Ville (max 10 pts) ──
        if ($offre->Ville && $candidat->Ville === $offre->Ville)
            $score += 10;

        // ── 5. CV uploadé (5 pts) ──
        if ($candidat->cv_path)
            $score += 5;

        return (int) round(min($score, 100));
    }
}