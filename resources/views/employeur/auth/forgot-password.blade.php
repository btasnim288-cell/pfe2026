{{-- resources/views/employeur/auth/forgot-password.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — CV Matching</title>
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
            color: #1f2937;
        }

        .auth-card    { background: #fff; border-radius: .75rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,.15); overflow: hidden; width: 100%; max-width: 28rem; }
        .auth-header  { background: linear-gradient(135deg, #1a2d5a 0%, #1e3a6e 60%, #2a4f8f 100%); padding: 1.5rem; }
        .auth-header h2 { font-size: 1.6rem; font-weight: 700; color: #fff; }
        .auth-header p  { color: #a0c4e8; margin-top: .3rem; font-size: .9rem; }
        .auth-body    { padding: 1.75rem; }

        .info-box {
            background: #f0f4ff; border: 1px solid #b0c8e8;
            border-radius: .6rem; padding: .875rem 1rem;
            font-size: .85rem; color: #1e3a6e;
            display: flex; gap: .65rem; align-items: flex-start;
            margin-bottom: 1.5rem;
        }

        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1.25rem; font-size: .9rem; }

        .form-label { display: block; font-size: .875rem; font-weight: 600; color: #111827; margin-bottom: .4rem; }
        .form-input { width: 100%; padding: .625rem .875rem; border: 1px solid #cbd5e1; border-radius: .5rem; font-size: .875rem; font-family: inherit; color: #111827; background: #fff; transition: all .2s; }
        .form-input:focus { outline: none; border-color: #1e3a6e; box-shadow: 0 0 0 3px rgba(30,58,110,.15); }
        .form-input.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: .25rem; display: block; }

        .btn-gradient {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            width: 100%; padding: .875rem;
            background: linear-gradient(135deg, #1a2d5a, #2a4f8f);
            color: #fff; border: none; border-radius: .5rem;
            font-size: .875rem; font-weight: 600; cursor: pointer;
            font-family: inherit; transition: all .2s; margin-top: 1.25rem;
        }
        .btn-gradient:hover { opacity: .9; box-shadow: 0 10px 15px -3px rgba(26,45,90,.3); transform: translateY(-1px); }

        .btn-secondary {
            display: inline-block; margin-top: .75rem;
            background: #fff; border: 2px solid #1e3a6e; color: #1e3a6e;
            border-radius: .5rem; padding: .5rem 1.25rem; cursor: pointer;
            font-weight: 600; font-size: .85rem; font-family: inherit;
            transition: background .2s, color .2s;
        }
        .btn-secondary:hover { background: #1e3a6e; color: #fff; }

        .success-card { text-align: center; padding: 1.5rem 1rem; }
        .success-icon { font-size: 3.5rem; margin-bottom: 1rem; }
        .success-card h3 { font-size: 1.3rem; font-weight: 700; color: #1e3a6e; margin-bottom: .5rem; }
        .success-card p  { color: #6b7280; font-size: .9rem; margin-bottom: 1rem; }
        .email-badge { display: inline-block; background: #dbeafe; color: #1e3a6e; padding: .35rem .85rem; border-radius: 9999px; font-weight: 600; font-size: .875rem; margin-bottom: 1rem; }

        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 1.25rem 0; }
        .lnk       { color: #1e3a6e; text-decoration: none; font-weight: 600; }
        .lnk:hover { color: #2a4f8f; text-decoration: underline; }

        /* Alerte succès verte */
        .alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1rem; font-size: .9rem; font-weight: 500; }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="auth-header">
            <h2>🔑 Mot de passe oublié</h2>
            <p>Réinitialisez votre accès facilement</p>
        </div>
        <div class="auth-body">

            @if(session('status'))
                <div class="success-card">
                    <div class="success-icon">📨</div>
                    <h3>Email envoyé !</h3>
                    <p>Un lien de réinitialisation a été envoyé à :</p>
                    <div class="email-badge">{{ old('email', request('email')) }}</div>
                    <p style="font-size:.82rem;color:#6b7280;">
                        Vérifiez votre boîte mail et cliquez sur le lien.<br>
                        Si vous ne le voyez pas, vérifiez vos spams.
                    </p>
                    <form id="resendForm" method="POST" action="{{ route('employeur.password.email') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ old('email') }}">
                        <button type="submit" class="btn-secondary">🔄 Renvoyer le lien</button>
                    </form>
                </div>

            @else

                @if($errors->any())
                    <div class="alert-error">
                        @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

             

                <form method="POST" action="{{ route('employeur.password.email') }}">
                    @csrf
                    <div style="margin-bottom:.5rem">
                        <label class="form-label">📧 Email de votre compte</label>
                        <input type="email" name="email"
                            class="form-input @error('email') is-invalid @enderror"
                            placeholder="contact@entreprise.com"
                            value="{{ old('email') }}"
                            autocomplete="email" autofocus>
                        @error('email')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <button type="submit" class="btn-gradient">
                        📨 Envoyer le lien de réinitialisation
                    </button>
                </form>

            @endif

            <div class="divider"></div>
            <p style="text-align:center; font-size:.875rem;">
                <a href="{{ route('employeur.login') }}" class="lnk">← Retour à la connexion</a>
            </p>

        </div>
    </div>

</body>
</html>