<?php
// ═══════════════════════════════════════════════════════
// app/Http/Controllers/Employeur/Auth/EmployeurAuthController.php
// ═══════════════════════════════════════════════════════
namespace App\Http\Controllers\Employeur\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employeur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EmployeurAuthController extends Controller
{
    // ── AFFICHER CONNEXION ──────────────────────────────
    public function showLogin()
    {
        if (Auth::guard('employeur')->check()) {
            return redirect()->route('employeur.dashboard');
        }
        return view('employeur.auth.login');
    }

    // ── TRAITER CONNEXION ───────────────────────────────
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => "L'email est obligatoire.",
            'email.email'       => "Format email invalide.",
            'password.required' => 'Le mot de passe est obligatoire.',
        ]);

        // Notre colonne s'appelle "Email" (majuscule)
        $credentials = [
            'Email'    => $request->email,
            'password' => $request->password,
        ];

        if (Auth::guard('employeur')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()
                ->intended(route('employeur.dashboard'))
                ->with('success', '✅ Connexion réussie. Bienvenue !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    // ── AFFICHER INSCRIPTION ────────────────────────────
    public function showRegister()
    {
        if (Auth::guard('employeur')->check()) {
            return redirect()->route('employeur.dashboard');
        }
        return view('employeur.auth.register');
    }

    // ── TRAITER INSCRIPTION ─────────────────────────────
    public function register(Request $request)
    {
        $validated = $request->validate([
            'Entreprise' => 'required|string|max:100',
            'Secteur'    => 'required|string|max:100',
            'Ville'      => 'required|string|max:100',
            'Email'      => 'required|email|max:100|unique:employeur,Email',
            'Telephone'  => 'nullable|numeric',
            'password'   => 'required|string|min:6|confirmed',
        ], [
            'Entreprise.required' => 'La raison sociale est obligatoire.',
            'Secteur.required'    => "Le secteur d'activité est obligatoire.",
            'Ville.required'      => 'La ville est obligatoire.',
            'Email.required'      => "L'email est obligatoire.",
            'Email.unique'        => 'Cet email est déjà utilisé.',
            'password.min'        => 'Minimum 6 caractères.',
            'password.confirmed'  => 'Les mots de passe ne correspondent pas.',
        ]);

        $employeur = Employeur::create([
            'Entreprise' => $validated['Entreprise'],
            'Secteur'    => $validated['Secteur'],
            'Ville'      => $validated['Ville'],
            'Email'      => $validated['Email'],
            'Telephone'  => $validated['Telephone'] ?? null,
            'password'   => Hash::make($validated['password']),
        ]);

        // Connexion automatique après inscription
        Auth::guard('employeur')->login($employeur);
        $request->session()->regenerate();

        return redirect()
            ->route('employeur.dashboard')
            ->with('success', '✅ Compte créé ! Bienvenue, ' . $employeur->Entreprise . ' !');
    }

    // ── DÉCONNEXION ─────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('employeur')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('employeur.login')
            ->with('success', 'Vous avez été déconnecté.');
    }
}
