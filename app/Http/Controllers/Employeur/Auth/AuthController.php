<?php

namespace App\Http\Controllers\Employeur\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Entreprise;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ── Afficher formulaire connexion ─────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // ── Traiter la connexion ──────────────────────────────────
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'))
                             ->with('success', 'Connexion réussie. Bienvenue !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    // ── Afficher formulaire inscription ───────────────────────
    public function showRegister()
    {
        return view('auth.register');
    }

    // ── Traiter l'inscription ─────────────────────────────────
    public function register(Request $request)
    {
        $validated = $request->validate([
            'raison_sociale' => ['required', 'string', 'max:255'],
            'secteur'        => ['required', 'string', 'max:100'],
            'pays'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email', 'unique:entreprises,email'],
            'nom_contact'    => ['required', 'string', 'max:100'],
            'prenom_contact' => ['required', 'string', 'max:100'],
            'password'       => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.unique'       => 'Cet email est déjà utilisé.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
        ]);

        $entreprise = Entreprise::create([
            'raison_sociale' => $validated['raison_sociale'],
            'secteur'        => $validated['secteur'],
            'pays'           => $validated['pays'],
            'email'          => $validated['email'],
            'nom_contact'    => $validated['nom_contact'],
            'prenom_contact' => $validated['prenom_contact'],
            'password'       => Hash::make($validated['password']),
        ]);

        Auth::login($entreprise);

        return redirect()->route('dashboard')
                         ->with('success', 'Compte créé avec succès. e, ' . $entreprise->raison_sociale . ' !');
    }

    // ── Déconnexion ───────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
                         ->with('success', 'Vous êtes déconnecté.');
    }
}



Auth::guard('company')->login($company);

return redirect()->route('company.dashboard');




  if (Auth::guard('company')->attempt($credentials)) {
    return redirect()->route('company.dashboard');
}

