<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation — CV Matching</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f9fafb 0%, #f0f4ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card   { background: #fff; border-radius: .75rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,.15); overflow: hidden; width: 100%; max-width: 28rem; }
        .auth-header { background: linear-gradient(135deg, #1a2d5a 0%, #1e3a6e 60%, #2a4f8f 100%); padding: 1.5rem; }
        .auth-header h2 { font-size: 1.6rem; font-weight: 700; color: #fff; }
        .auth-header p  { color: #a0c4e8; margin-top: .3rem; font-size: .9rem; }
        .auth-body   { padding: 1.75rem; }
        .form-group  { margin-bottom: 1rem; }
        .form-label  { display: block; font-size: .875rem; font-weight: 600; color: #111827; margin-bottom: .4rem; }
        .form-input  { width: 100%; padding: .625rem .875rem; border: 1px solid #cbd5e1; border-radius: .5rem; font-size: .875rem; font-family: inherit; color: #111827; transition: all .2s; }
        .form-input:focus { outline: none; border-color: #1e3a6e; box-shadow: 0 0 0 3px rgba(30,58,110,.15); }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: .25rem; display: block; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1rem; font-size: .9rem; }
        .btn-gradient { display: flex; align-items: center; justify-content: center; gap: 8px; width: 100%; padding: .875rem; background: linear-gradient(135deg, #1a2d5a, #2a4f8f); color: #fff; border: none; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; font-family: inherit; transition: all .2s; margin-top: 1.25rem; }
        .btn-gradient:hover { opacity: .9; transform: translateY(-1px); }
        .back-link { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; font-size: .875rem; text-decoration: none; margin-bottom: 1.5rem; }
        .back-link:hover { color: #1e3a6e; }
    </style>
</head>
<body>
    <div class="auth-card">
        <div class="auth-header">
            <h2>🔒 Nouveau mot de passe</h2>
            <p>Créez un mot de passe sécurisé</p>
        </div>
        <div class="auth-body">

            <a href="{{ route('candidat.login') }}" class="back-link">← Retour à la connexion</a>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('candidat.password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="form-group">
                    <label class="form-label">📧 Adresse email</label>
                    <input type="email" name="email"
                        class="form-input @error('email') is-invalid @enderror"
                        value="{{ old('email', $email) }}" required>
                    @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">🔑 Nouveau mot de passe</label>
                    <input type="password" name="password"
                        class="form-input @error('password') is-invalid @enderror"
                        required autocomplete="new-password">
                    @error('password')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">🔑 Confirmer le mot de passe</label>
                    <input type="password" name="password_confirmation"
                        class="form-input" required autocomplete="new-password">
                </div>

                <button type="submit" class="btn-gradient">
                    ✅ Réinitialiser le mot de passe
                </button>
            </form>

        </div>
    </div>
</body>
</html>