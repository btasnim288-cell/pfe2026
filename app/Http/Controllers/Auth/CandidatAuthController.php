<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Candidat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class CandidatAuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

   public function login(Request $request)
{
    $request->validate([
        'email'    => ['required', 'email'],
        'password' => ['required'],
    ]);

    $candidat = Candidat::where('Email', $request->email)->first();

    if ($candidat && Hash::check($request->password, $candidat->password)) {
        Auth::guard('candidat')->login($candidat, false);
        $request->session()->regenerate();
        return redirect()->route('candidat.dashboard')
                         ->with('success', 'Bienvenue ' . $candidat->Prenom . ' !');
    }

    return back()->withInput($request->only('email'))
                 ->withErrors(['email' => 'Email ou mot de passe incorrect.']);
}
    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'prenom'    => ['required', 'string', 'max:100'],
            'nom'       => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:candidat,Email'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'confirmed', Password::min(8)],
        ]);

        $candidat = Candidat::create([
            'Prenom'            => $data['prenom'],
            'Nom'               => $data['nom'],
            'Email'             => $data['email'],
            'Telephone'         => $data['telephone'] ?? null,
            'password'          => Hash::make($data['password']),
            'profile_completed' => false,
        ]);

        Auth::guard('candidat')->login($candidat);

        return redirect()->route('candidat.formulaire')
                         ->with('success', 'Compte créé ! Bienvenue ' . $candidat->Prenom . ' !');
    }

    public function showForgotPassword() { return view('auth.forgot-password'); }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email']]);
        return back()->with('status', 'Lien envoyé !');
    }

    public function dashboard()
    {
        $candidat   = Auth::guard('candidat')->user();
        $candidatId = $candidat->getAuthIdentifier();

        $mesComps = array_filter(
            array_map('trim', explode(',', strtolower($candidat->Competences ?? '')))
        );

        $ville      = request('ville');
        $titre      = request('titre');
        $competence = request('competence');
        $experience = request('experience');

        $offresQuery = \App\Models\Offre::query()
            ->where('statut_admin', 'approuvee');

        if (!empty($mesComps)) {
            $offresQuery->where(function ($q) use ($mesComps) {
                foreach ($mesComps as $comp) {
                    $q->orWhere('Competences_Requises', 'LIKE', '%' . $comp . '%');
                }
            });
        }

        $offresQuery
            ->when($ville,      fn($q) => $q->where('Ville', $ville))
            ->when($titre,      fn($q) => $q->where('Titre_Poste', $titre))
            ->when($competence, fn($q) => $q->where('Competences_Requises', 'LIKE', '%' . $competence . '%'))
            ->when($experience !== null && $experience !== '',
                   fn($q) => $q->where('Experience_Min', '<=', (int) $experience));

        $offres = $offresQuery->paginate(8)->withQueryString();

        $villes      = \App\Models\Offre::where('statut_admin', 'approuvee')->distinct()->pluck('Ville')->filter()->sort()->values();
        $titres      = \App\Models\Offre::where('statut_admin', 'approuvee')->distinct()->pluck('Titre_Poste')->filter()->sort()->values();
        $totalOffres = \App\Models\Offre::where('statut_admin', 'approuvee')->count();

        $candidatures = \App\Models\Candidature::with('offre')
            ->where('candidat_id', $candidatId)
            ->orderByDesc('created_at')
            ->get();

        $notifications = DB::table('notifications')
            ->where('candidat_id', $candidatId)
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.candidat', compact(
            'candidat', 'offres', 'villes', 'titres',
            'totalOffres', 'candidatures', 'notifications'
        ));
    }

    public function logout(Request $request)
    {
        Auth::guard('candidat')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('candidat.login')->with('success', 'Déconnecté avec succès.');
    }
}