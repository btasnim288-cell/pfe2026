
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Inscription Candidat — ATCT</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet"/>
    <style>
        *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
        body { font-family:'Open Sans',sans-serif; background:#f4f6fa; min-height:100vh; color:#1a2040; display:flex; flex-direction:column; }
        .header { background:#fff; padding:10px 24px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #dce3f0; box-shadow:0 1px 6px rgba(0,0,0,.07); }
        .lang-sw { display:flex; gap:3px; }
        .lang-btn { padding:5px 11px; border-radius:4px; border:1px solid #dce3f0; background:transparent; color:#555; font-size:11.5px; font-weight:600; cursor:pointer; font-family:inherit; transition:.2s; }
        .lang-btn.active { background:#1a3a6b; color:#fff; border-color:#1a3a6b; }
        .mon-espace-btn { background:#1a3a6b; color:#fff; border:none; padding:9px 17px; border-radius:6px; font-size:12.5px; font-weight:700; cursor:pointer; font-family:inherit; }
        .tabs-bar { background:#1a3a6b; display:flex; align-items:stretch; }
        .tab-btn { height:44px; padding:0 22px; color:rgba(255,255,255,.75); font-size:12.5px; font-weight:700; display:flex; align-items:center; gap:6px; text-decoration:none; transition:.15s; border-right:1px solid rgba(255,255,255,.12); }
        .tab-btn:hover { background:rgba(255,255,255,.1); color:#fff; }
        .tab-btn.c { background:#1e3d7a; } .tab-btn.e { background:#2856a3; } .tab-btn.a { background:#3a6fcc; }
        .tab-btn.active-tab { border-bottom:3px solid #e07320; color:#fff; }
        .auth-wrap { display:flex; flex:1; }
        .auth-main { flex:1; display:flex; align-items:flex-start; justify-content:center; padding:36px 20px; background:linear-gradient(135deg,#f0f4ff 0%,#f8faff 50%,#fff8f0 100%); }
        .auth-card { background:#fff; border-radius:16px; box-shadow:0 8px 40px rgba(26,58,107,.12); width:100%; max-width:520px; overflow:hidden; }
        .auth-header { background:#1a3a6b; padding:28px 32px; }
        .auth-header h2 { font-size:22px; font-weight:800; color:#fff; margin-bottom:4px; }
        .auth-header p { color:rgba(255,255,255,.6); font-size:13px; }
        .auth-header p a { color:#e07320; font-weight:700; text-decoration:none; }
        .auth-header p a:hover { text-decoration:underline; }
        .auth-body { padding:32px; }
        .alert { padding:11px 16px; border-radius:8px; font-size:13px; margin-bottom:18px; border-left:4px solid; }
        .alert-success { background:#f0fff4; border-color:#1a6b3a; color:#1a6b3a; }
        .alert-error { background:#fff0f0; border-color:#e07320; color:#c0392b; }
        .alert ul { padding-left:16px; margin:0; }
        .form-grid-2 { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-group { margin-bottom:16px; }
        .form-label { display:block; font-size:13px; font-weight:700; color:#1a2040; margin-bottom:6px; }
        .required { color:#e07320; }
        .form-input { width:100%; padding:11px 14px; border:1.5px solid #dce3f0; border-radius:8px; font-size:13.5px; font-family:inherit; color:#1a2040; background:#f8faff; outline:none; transition:all .2s; }
        .form-input:focus { border-color:#1a3a6b; background:#fff; box-shadow:0 0 0 3px rgba(26,58,107,.08); }
        .form-input.is-invalid { border-color:#e07320; background:#fff8f4; }
        .invalid-feedback { color:#e07320; font-size:12px; margin-top:4px; display:block; font-weight:600; }
        input[type="checkbox"] { accent-color:#1a3a6b; }

        /* ── Eye toggle ── */
        .input-pwd-wrap { position:relative; }
        .input-pwd-wrap .form-input { padding-right:42px; }
        .toggle-pwd {
            position:absolute; right:12px; top:50%;
            transform:translateY(-50%);
            background:none; border:none; cursor:pointer;
            color:#aab4cc; padding:2px; line-height:1;
            transition:color .2s;
        }
        .toggle-pwd:hover { color:#1a3a6b; }
        .toggle-pwd svg { width:18px; height:18px; display:block; }

        .password-strength { margin-top:6px; display:flex; gap:4px; align-items:center; }
        .strength-bar { height:3px; flex:1; border-radius:2px; background:#eaecf5; transition:background .3s; }
        .strength-label { font-size:11px; color:#aab4cc; min-width:40px; text-align:right; }
        .cgu-wrap { display:flex; align-items:flex-start; gap:10px; margin-bottom:18px; padding:13px 15px; background:#f8faff; border:1.5px solid #dce3f0; border-radius:8px; }
        .cgu-wrap input[type="checkbox"] { width:15px; height:15px; flex-shrink:0; margin-top:2px; cursor:pointer; }
        .cgu-wrap label { font-size:12.5px; color:#555; line-height:1.5; cursor:pointer; }
        .cgu-wrap label a { color:#1a3a6b; font-weight:700; text-decoration:none; }
        .cgu-wrap label a:hover { color:#e07320; text-decoration:underline; }
        .btn-submit { width:100%; padding:13px; background:#1a3a6b; color:#fff; border:none; border-radius:9px; font-size:14px; font-weight:700; cursor:pointer; font-family:inherit; transition:all .2s; letter-spacing:.3px; }
        .btn-submit:hover { background:#0f2550; box-shadow:0 4px 16px rgba(26,58,107,.3); transform:translateY(-1px); }

        /* ── Phone ── */
        .phone-wrapper { display:flex; align-items:center; border:1.5px solid #dce3f0; border-radius:8px; background:#fff; transition:all .2s; position:relative; }
        .phone-wrapper:focus-within { border-color:#1a3a6b; box-shadow:0 0 0 3px rgba(26,58,107,.08); }
        .phone-wrapper.phone-error { border-color:#e07320 !important; box-shadow:0 0 0 3px rgba(224,115,32,.1) !important; }
        .phone-wrapper.phone-ok { border-color:#1a3a6b !important; box-shadow:0 0 0 3px rgba(26,58,107,.1) !important; }
        .phone-country { display:flex; align-items:center; gap:6px; padding:0 10px 0 12px; background:#f0f4ff; border-right:1.5px solid #dce3f0; cursor:pointer; position:relative; min-width:118px; height:100%; min-height:42px; user-select:none; flex-shrink:0; border-radius:6px 0 0 6px; }
        .phone-country:hover { background:#e8eef8; }
        .phone-flag { font-size:19px; }
        .phone-code { font-size:.84rem; font-weight:700; color:#1a3a6b; }
        .phone-arrow { font-size:10px; color:#aab4cc; margin-left:auto; transition:transform .2s; }
        .phone-arrow.rotated { transform:rotate(180deg); }
        .phone-dropdown { display:none; position:absolute; top:calc(100% + 6px); left:0; width:295px; background:white; border:1.5px solid #dce3f0; border-radius:12px; box-shadow:0 12px 35px rgba(26,58,107,.15); z-index:9999; overflow:hidden; }
        .phone-dropdown.open { display:block; }
        .phone-search { padding:10px; border-bottom:1px solid #f0f4ff; }
        .phone-search input { width:100%; padding:8px 12px; border:1.5px solid #dce3f0; border-radius:8px; font-size:13px; outline:none; font-family:inherit; }
        .phone-search input:focus { border-color:#1a3a6b; }
        .phone-list { overflow-y:auto; max-height:240px; }
        .phone-option { display:flex; align-items:center; gap:10px; padding:10px 14px; cursor:pointer; font-size:13px; color:#1a2040; transition:background .15s; }
        .phone-option:hover { background:#f0f4ff; }
        .phone-option.selected { background:#e8eef8; font-weight:700; color:#1a3a6b; }
        .phone-option-flag { font-size:18px; flex-shrink:0; }
        .phone-option-name { flex:1; font-size:13px; }
        .phone-option-meta { text-align:right; line-height:1.4; }
        .phone-option-dial { font-size:12px; font-weight:700; color:#6b7280; display:block; }
        .phone-option-digits { font-size:11px; color:#aab4cc; display:block; }
        .phone-number-input { flex:1; border:none !important; outline:none !important; box-shadow:none !important; padding:.625rem .875rem; font-size:.9rem; font-family:inherit; color:#1a2040; background:transparent; letter-spacing:1px; min-width:0; }
        .phone-counter { padding:0 10px; font-size:11px; font-weight:700; color:#aab4cc; white-space:nowrap; flex-shrink:0; }
        .phone-counter.ok { color:#1a3a6b; }
        .phone-counter.error { color:#e07320; }
        .phone-hint { font-size:12px; margin-top:5px; min-height:18px; display:flex; align-items:center; gap:4px; }
        .phone-hint.info { color:#aab4cc; }
        .phone-hint.ok { color:#1a3a6b; font-weight:600; }
        .phone-hint.error { color:#e07320; font-weight:600; }

        @media (max-width:768px) { .auth-main { padding:20px; } .form-grid-2 { grid-template-columns:1fr; } }
    </style>
</head>
<body>

<div class="header">
    <a href="<?php echo e(url('/')); ?>">
        <img src="<?php echo e(asset('images/atct-logo.jpg')); ?>" alt="ATCT" height="48">
    </a>
    <div style="display:flex;align-items:center;gap:8px;">
        <div class="lang-sw">
            <button class="lang-btn active">Français</button>
            <button class="lang-btn">English</button>
            <button class="lang-btn">العربية</button>
        </div>
        <button class="mon-espace-btn">MON ESPACE ▾</button>
    </div>
</div>

<div class="tabs-bar">
    <a href="<?php echo e(route('candidat.login')); ?>"  class="tab-btn c active-tab">👤 Candidat</a>
    <a href="<?php echo e(route('employeur.login')); ?>" class="tab-btn e">🏢 Employeur</a>
    <a href="<?php echo e(route('admin.login')); ?>"     class="tab-btn a">⚙️ Administration</a>
</div>

<div class="auth-wrap">
    <div class="auth-main">
        <div class="auth-card">
            <div class="auth-header">
                <h2>📄 Inscription Candidat</h2>
                <p>Déjà inscrit ? <a href="<?php echo e(route('candidat.login')); ?>">Se connecter →</a></p>
            </div>
            <div class="auth-body">

                <?php if(session('success')): ?>
                    <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-error">
                        <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('candidat.register')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label">Prénom <span class="required">*</span></label>
                            <input type="text" name="prenom" class="form-input <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('prenom')); ?>">
                            <?php $__errorArgs = ['prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nom <span class="required">*</span></label>
                            <input type="text" name="nom" class="form-input <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('nom')); ?>">
                            <?php $__errorArgs = ['nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Adresse email <span class="required">*</span></label>
                        <input type="email" name="email" class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email')); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Téléphone <span class="required">*</span></label>
                        <div class="phone-wrapper" id="phoneWrapper">
                            <div class="phone-country" id="phoneCountry" onclick="toggleDropdown()">
                                <span class="phone-flag" id="selectedFlag">🇹🇳</span>
                                <span class="phone-code" id="selectedCode">+216</span>
                                <span class="phone-arrow" id="phoneArrow">▾</span>
                                <div class="phone-dropdown" id="phoneDropdown">
                                    <div class="phone-search">
                                        <input type="text" id="countrySearch" onclick="event.stopPropagation()" oninput="filterCountries(this.value)">
                                    </div>
                                    <div class="phone-list" id="phoneList"></div>
                                </div>
                            </div>
                            <input type="tel" id="phoneNumber" class="phone-number-input" maxlength="8" oninput="handlePhoneInput(this)">
                            <span class="phone-counter" id="phoneCounter">0/8</span>
                            <input type="hidden" name="telephone" id="fullPhone" value="<?php echo e(old('telephone')); ?>">
                        </div>
                        <div class="phone-hint info" id="phoneHint">📋 Tunisie : 8 chiffres requis</div>
                        <?php $__errorArgs = ['telephone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="form-group">
                        <label class="form-label">Mot de passe <span class="required">*</span></label>
                        <div class="input-pwd-wrap">
                            <input type="password" name="password" id="password"
                                class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                oninput="checkStrength(this.value)" required>
                            <button type="button" class="toggle-pwd" onclick="togglePwd('password', this)">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar" id="b1"></div>
                            <div class="strength-bar" id="b2"></div>
                            <div class="strength-bar" id="b3"></div>
                            <div class="strength-bar" id="b4"></div>
                            <span class="strength-label" id="slabel">—</span>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="form-group">
                        <label class="form-label">Confirmer le mot de passe <span class="required">*</span></label>
                        <div class="input-pwd-wrap">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="form-input" required>
                            <button type="button" class="toggle-pwd" onclick="togglePwd('password_confirmation', this)">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="cgu-wrap">
                        <input type="checkbox" id="cgu" name="cgu" required>
                        <label for="cgu">J'accepte les <a href="#">conditions d'utilisation</a> et la <a href="#">politique de confidentialité</a>.</label>
                    </div>

                    <button type="submit" class="btn-submit">🚀 Créer mon compte →</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
/* ── SVG icons ── */
const eyeOpen = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" width="18" height="18">
    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
</svg>`;

const eyeOff = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" width="18" height="18">
    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.563-4.262M6.343 6.343A9.97 9.97 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.97 9.97 0 01-1.357 2.571M6.343 6.343L3 3m3.343 3.343l11.314 11.314M3 3l18 18"/>
</svg>`;

function togglePwd(id, btn) {
    const input = document.getElementById(id);
    const isHidden = input.type === 'password';
    input.type = isHidden ? 'text' : 'password';
    btn.innerHTML = isHidden ? eyeOff : eyeOpen;
}

/* ── Password strength ── */
function checkStrength(pwd) {
    const colors = {1:'#e07320', 2:'#f0a030', 3:'#3a8f52', 4:'#1a3a6b'};
    const labels = {1:'Faible',  2:'Moyen',   3:'Bon',     4:'Fort'   };
    let score = 0;
    if (pwd.length >= 8)          score++;
    if (/[A-Z]/.test(pwd))        score++;
    if (/[0-9]/.test(pwd))        score++;
    if (/[^A-Za-z0-9]/.test(pwd)) score++;
    [1,2,3,4].forEach(i => {
        document.getElementById('b'+i).style.background = i <= score ? colors[score] : '#eaecf5';
    });
    const lbl = document.getElementById('slabel');
    lbl.textContent = score > 0 ? labels[score] : '—';
    lbl.style.color = score > 0 ? colors[score] : '#aab4cc';
}

/* ── Phone ── */
const countries = [
    { name:'Tunisie',       flag:'🇹🇳', dial:'+216', digits:8,  placeholder:'XX XXX XXX' },
    { name:'France',        flag:'🇫🇷', dial:'+33',  digits:9,  placeholder:'X XX XX XX XX' },
    { name:'Algérie',       flag:'🇩🇿', dial:'+213', digits:9,  placeholder:'XXX XXX XXX' },
    { name:'Maroc',         flag:'🇲🇦', dial:'+212', digits:9,  placeholder:'XXX XXX XXX' },
    { name:'Belgique',      flag:'🇧🇪', dial:'+32',  digits:9,  placeholder:'XXX XX XX XX' },
    { name:'Suisse',        flag:'🇨🇭', dial:'+41',  digits:9,  placeholder:'XX XXX XX XX' },
    { name:'Canada',        flag:'🇨🇦', dial:'+1',   digits:10, placeholder:'XXX XXX XXXX' },
    { name:'États-Unis',    flag:'🇺🇸', dial:'+1',   digits:10, placeholder:'XXX XXX XXXX' },
    { name:'Allemagne',     flag:'🇩🇪', dial:'+49',  digits:10, placeholder:'XXXX XXXXXX' },
    { name:'Italie',        flag:'🇮🇹', dial:'+39',  digits:10, placeholder:'XXX XXX XXXX' },
    { name:'Espagne',       flag:'🇪🇸', dial:'+34',  digits:9,  placeholder:'XXX XXX XXX' },
    { name:'Royaume-Uni',   flag:'🇬🇧', dial:'+44',  digits:10, placeholder:'XXXX XXXXXX' },
    { name:'Arabie Saoudite',flag:'🇸🇦',dial:'+966', digits:9,  placeholder:'XX XXX XXXX' },
    { name:'Émirats Arabes',flag:'🇦🇪', dial:'+971', digits:9,  placeholder:'XX XXX XXXX' },
    { name:'Qatar',         flag:'🇶🇦', dial:'+974', digits:8,  placeholder:'XXXX XXXX' },
    { name:'Libye',         flag:'🇱🇾', dial:'+218', digits:9,  placeholder:'XX XXX XXXX' },
    { name:'Égypte',        flag:'🇪🇬', dial:'+20',  digits:10, placeholder:'XXX XXX XXXX' },
    { name:'Sénégal',       flag:'🇸🇳', dial:'+221', digits:9,  placeholder:'XX XXX XXXX' },
    { name:'Côte d\'Ivoire',flag:'🇨🇮', dial:'+225', digits:10, placeholder:'XX XX XX XX XX' },
    { name:'Cameroun',      flag:'🇨🇲', dial:'+237', digits:9,  placeholder:'XXX XXX XXX' },
];

let sel = countries[0], open = false;

function renderList(filter = '') {
    const filtered = countries.filter(c =>
        c.name.toLowerCase().includes(filter.toLowerCase()) || c.dial.includes(filter)
    );
    document.getElementById('phoneList').innerHTML = filtered.map((c, i) =>
        `<div class="phone-option ${c.dial===sel.dial&&c.name===sel.name?'selected':''}"
              onclick="selectCountry(${countries.indexOf(c)}, event)">
            <span class="phone-option-flag">${c.flag}</span>
            <span class="phone-option-name">${c.name}</span>
            <div class="phone-option-meta">
                <span class="phone-option-dial">${c.dial}</span>
                <span class="phone-option-digits">${c.digits} chiffres</span>
            </div>
        </div>`
    ).join('');
}

function selectCountry(idx, e) {
    e.stopPropagation();
    sel = countries[idx];
    document.getElementById('selectedFlag').textContent  = sel.flag;
    document.getElementById('selectedCode').textContent  = sel.dial;
    const input = document.getElementById('phoneNumber');
    input.maxLength   = sel.digits;
    input.placeholder = sel.placeholder;
    input.value       = '';
    document.getElementById('phoneCounter').textContent  = `0/${sel.digits}`;
    document.getElementById('phoneCounter').className    = 'phone-counter';
    document.getElementById('phoneHint').className       = 'phone-hint info';
    document.getElementById('phoneHint').textContent     = `📋 ${sel.name} : ${sel.digits} chiffres requis`;
    document.getElementById('phoneWrapper').className    = 'phone-wrapper';
    document.getElementById('fullPhone').value           = '';
    closeDropdown();
    input.focus();
}

function handlePhoneInput(input) {
    input.value = input.value.replace(/\D/g, '').slice(0, sel.digits);
    const len = input.value.length, max = sel.digits;
    const counter = document.getElementById('phoneCounter');
    const hint    = document.getElementById('phoneHint');
    const wrapper = document.getElementById('phoneWrapper');
    counter.textContent = `${len}/${max}`;
    if (len === 0) {
        counter.className = 'phone-counter';
        hint.className    = 'phone-hint info';
        hint.textContent  = `📋 ${sel.name} : ${max} chiffres requis`;
        wrapper.className = 'phone-wrapper';
        document.getElementById('fullPhone').value = '';
    } else if (len < max) {
        counter.className = 'phone-counter error';
        hint.className    = 'phone-hint error';
        hint.textContent  = `⚠️ Encore ${max - len} chiffre(s) à saisir`;
        wrapper.className = 'phone-wrapper phone-error';
        document.getElementById('fullPhone').value = '';
    } else {
        counter.className = 'phone-counter ok';
        hint.className    = 'phone-hint ok';
        hint.textContent  = '✅ Numéro complet !';
        wrapper.className = 'phone-wrapper phone-ok';
        document.getElementById('fullPhone').value = sel.dial + input.value;
    }
}

function toggleDropdown() {
    open = !open;
    document.getElementById('phoneDropdown').classList.toggle('open', open);
    document.getElementById('phoneArrow').classList.toggle('rotated', open);
    if (open) {
        document.getElementById('countrySearch').value = '';
        renderList();
        setTimeout(() => document.getElementById('countrySearch').focus(), 50);
    }
}

function closeDropdown() {
    open = false;
    document.getElementById('phoneDropdown').classList.remove('open');
    document.getElementById('phoneArrow').classList.remove('rotated');
}

function filterCountries(val) { renderList(val); }

document.addEventListener('click', e => {
    if (!document.getElementById('phoneCountry').contains(e.target)) closeDropdown();
});

renderList();
</script>
</body>
</html><?php /**PATH C:\wamp64\www\bi\resources\views/auth/register.blade.php ENDPATH**/ ?>