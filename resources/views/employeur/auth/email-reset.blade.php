<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f3f4f6; margin: 0; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(to right, #1e3a6e, #2a4f8f); padding: 30px; text-align: center; }
        .header h1 { color: #fff; margin: 0; font-size: 22px; }
        .header p  { color: #a0c0e8; margin: 5px 0 0; font-size: 14px; }
        .body { padding: 30px; }
        .body p { color: #374151; line-height: 1.6; }
        .btn { display: block; text-align: center; background: linear-gradient(to right, #1e3a6e, #2a5298); color: #fff; padding: 14px 24px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 16px; margin: 24px 0; }
        .btn:hover { background: linear-gradient(to right, #162e58, #1e3a6e); }
        .footer { background: #f9fafb; padding: 16px 30px; text-align: center; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
        .url-box { background: #f0f4ff; border: 1px solid #c0d0e8; border-radius: 6px; padding: 10px; word-break: break-all; font-size: 12px; color: #1e3a6e; margin-top: 16px; }
        .expire { color: #e8820c; font-size: 13px; }
        .accent { color: #e8820c; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🔑 CV Matching</h1>
            <p>Réinitialisation de mot de passe</p>
        </div>
        <div class="body">
            <p>Bonjour <strong>{{ $employeur->Entreprise }}</strong>,</p>
            <p>Vous avez demandé la réinitialisation de votre mot de passe. Cliquez sur le bouton ci-dessous :</p>
            <a href="{{ $resetUrl }}" class="btn">
                🔐 Réinitialiser mon mot de passe
            </a>
            <p class="expire">
                ⏱️ Ce lien expire dans <strong>60 minutes</strong>.
            </p>
            <p style="font-size:13px;color:#6b7280">
                Si vous n'avez pas demandé cette réinitialisation, ignorez cet email.
            </p>
            <div class="url-box">
                Si le bouton ne fonctionne pas, copiez ce lien :<br>
                {{ $resetUrl }}
            </div>
        </div>
        <div class="footer">
            © {{ date('Y') }} CV Matching — <span class="accent">Plateforme Intelligente</span>
        </div>
    </div>
</body>
</html>
