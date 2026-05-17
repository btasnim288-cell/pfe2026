<?php

namespace App\Http\Controllers\Employeur\Auth;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyAuthController extends Controller
{
    /*
    |------------------------------------------------------------------
    | CONNEXION
    |------------------------------------------------------------------
    */

    public function showLogin()
    {
        // Si déjà connecté, rediriger vers le dashboard
        if (Auth::guard('company')->check()) {
            return redirect()->route('company.dashboard');
        }
        return view('company.auth.login');
    }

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

        $credentials = $request->only('email', 'password');

        if (Auth::guard('company')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Tracking dernière connexion
            Auth::guard('company')->user()->update([
                'last_login_at' => now(),
                'last_login_ip' => $request->ip(),
            ]);

            return redirect()
                ->intended(route('company.dashboard'))
                ->with('success', '✅ Connexion réussie. Bienvenue !');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email ou mot de passe incorrect.']);
    }

    /*
    |------------------------------------------------------------------
    | INSCRIPTION
    |------------------------------------------------------------------
    */

    public function showRegister()
    {
        if (Auth::guard('company')->check()) {
            return redirect()->route('company.dashboard');
        }
        return view('company.auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            // Section 1 — Entreprise
            'name'               => 'required|string|max:255',
            'sector'             => 'required|string|max:100',
            'country'            => 'required|string|max:100',
            'email'              => 'required|email|max:255|unique:companies,email',
            // Section 2 — Contact (stocké dans description car pas de colonnes dédiées)
            'contact_last_name'  => 'required|string|max:100',
            'contact_first_name' => 'required|string|max:100',
            'phone'              => 'nullable|string|max:20',
            'city'               => 'nullable|string|max:100',
            // Section 3 — Compte
            'password'           => 'required|string|min:8|confirmed',
        ], [
            'name.required'              => 'La raison sociale est obligatoire.',
            'sector.required'            => "Le secteur d'activité est obligatoire.",
            'country.required'           => 'Le pays est obligatoire.',
            'email.required'             => "L'email est obligatoire.",
            'email.unique'               => 'Cet email est déjà utilisé.',
            'contact_last_name.required' => 'Le nom du contact est obligatoire.',
            'contact_first_name.required'=> 'Le prénom du contact est obligatoire.',
            'password.min'               => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed'         => 'Les mots de passe ne correspondent pas.',
        ]);

        $company = Company::create([
            'name'        => $validated['name'],
            'sector'      => $validated['sector'],
            'country'     => $validated['country'],
            'email'       => $validated['email'],
            'phone'       => $validated['phone'] ?? null,
            'city'        => $validated['city'] ?? null,
            // Nom + prénom du contact stockés dans description
            'description' => 'Contact : ' . $validated['contact_first_name'] . ' ' . $validated['contact_last_name'],
            'password'    => Hash::make($validated['password']),
            'status'      => 'active',
        ]);

        Auth::guard('company')->login($company);
        $request->session()->regenerate();

        return redirect()
            ->route('company.dashboard')
            ->with('success', '✅ Compte créé ! Bienvenue, ' . $company->name . ' !');
    }

    /*
    |------------------------------------------------------------------
    | DÉCONNEXION
    |------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::guard('company')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('company.login')
            ->with('success', 'Vous avez été déconnecté.');
    }
}
