
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Entreprise — ATCT</title>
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
        .tab-btn.c { background:#1e3d7a; }
        .tab-btn.e { background:#2856a3; }
        .tab-btn.a { background:#3a6fcc; }
        .tab-btn.active-tab { border-bottom:3px solid #e07320; color:#fff; }
        .auth-wrap { display:flex; flex:1; }
        .auth-sidebar { width:260px; background:#fff; border-right:1px solid #dce3f0; padding:24px 16px; display:flex; flex-direction:column; flex-shrink:0; }
        .sidebar-brand { font-size:16px; font-weight:800; color:#1a3a6b; margin-bottom:20px; padding-bottom:12px; border-bottom:2px solid #e07320; display:flex; align-items:center; gap:8px; }
        .nav-list { display:flex; flex-direction:column; gap:4px; flex:1; }
        .nav-item { display:flex; align-items:center; gap:8px; padding:11px 14px; border-radius:8px; font-size:13px; font-weight:600; color:#555; text-decoration:none; transition:all .2s; }
        .nav-item:hover { background:#f0f4ff; color:#1a3a6b; }
        .nav-item.active { background:#1a3a6b; color:#fff; }
        .auth-main { flex:1; display:flex; align-items:flex-start; justify-content:center; padding:36px 28px; background:linear-gradient(135deg,#f0f4ff 0%,#f8faff 50%,#fff8f0 100%); }
        .auth-card { background:#fff; border-radius:16px; box-shadow:0 8px 40px rgba(26,58,107,.12); width:100%; max-width:760px; overflow:hidden; }
        .auth-header { background:#1a3a6b; padding:28px 32px; }
        .auth-header h2 { font-size:22px; font-weight:800; color:#fff; margin-bottom:4px; }
        .auth-header p { color:rgba(255,255,255,.6); font-size:13px; }
        .auth-body { padding:32px; }
        .alert { padding:11px 16px; border-radius:8px; font-size:13px; margin-bottom:18px; border-left:4px solid; }
        .alert-error { background:#fff0f0; border-color:#e07320; color:#c0392b; }
        .alert ul { padding-left:16px; margin:0; }
        .section-card { background:#f8faff; border-radius:12px; padding:24px; margin-bottom:20px; border:1.5px solid #dce3f0; }
        .section-card h3 { font-size:14px; font-weight:800; color:#1a3a6b; margin-bottom:16px; display:flex; align-items:center; gap:7px; padding-bottom:10px; border-bottom:2px solid #dce3f0; }
        .section-card h3::before { content:''; width:3px; height:14px; background:#e07320; border-radius:2px; display:inline-block; }
        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:14px; }
        .form-full { grid-column:1/-1; }
        .form-label { display:block; font-size:13px; font-weight:700; color:#1a2040; margin-bottom:6px; }
        .form-input,.form-select { width:100%; padding:10px 14px; border:1.5px solid #dce3f0; border-radius:8px; font-size:13.5px; font-family:inherit; color:#1a2040; background:#fff; outline:none; transition:all .2s; }
        .form-input:focus,.form-select:focus { border-color:#1a3a6b; box-shadow:0 0 0 3px rgba(26,58,107,.08); background:#fff; }
        .form-input.is-invalid,.form-select.is-invalid { border-color:#e07320; background:#fff8f4; }
        .invalid-feedback { color:#e07320; font-size:12px; margin-top:4px; display:block; font-weight:600; }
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
        .btn { display:inline-flex; align-items:center; justify-content:center; gap:.35rem; padding:.625rem 1.25rem; border-radius:8px; font-size:13.5px; font-weight:700; cursor:pointer; text-decoration:none; border:none; transition:all .2s; font-family:inherit; }
        .btn-primary { background:#1a3a6b; color:#fff; }
        .btn-primary:hover { background:#0f2550; box-shadow:0 4px 16px rgba(26,58,107,.3); transform:translateY(-1px); }
        .btn-secondary { background:#eaecf5; color:#1a2040; }
        .btn-secondary:hover { background:#dce3f0; }
        .required { color:#e07320; }
        .text-gray { color:#aab4cc; }
        .text-xs { font-size:.75rem; }
        @media (max-width:768px) { .auth-sidebar { display:none; } .form-grid { grid-template-columns:1fr; } .auth-main { padding:20px; } }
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
    <a href="<?php echo e(route('candidat.login')); ?>"  class="tab-btn c">👤 Candidat</a>
    <a href="<?php echo e(route('employeur.login')); ?>" class="tab-btn e active-tab">🏢 Employeur</a>
    <a href="<?php echo e(route('admin.login')); ?>"     class="tab-btn a">⚙️ Administration</a>
</div>


    <div class="auth-main">
        <div class="auth-card">
            <div class="auth-header">
                <h2>🏢 Inscription Entreprise</h2>
                <p>Créez votre compte pour accéder à notre plateforme</p>
            </div>
            <div class="auth-body">

                <?php if($errors->any()): ?>
                    <div class="alert alert-error">
                        <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('employeur.register.post')); ?>">
                    <?php echo csrf_field(); ?>

                    <div class="section-card">
                        <h3>Informations de l'Entreprise</h3>
                        <div class="form-grid">
                            <div class="form-full">
                                <label class="form-label">Raison sociale <span class="required">*</span></label>
                                <input type="text" name="Entreprise" class="form-input <?php $__errorArgs = ['Entreprise'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  value="<?php echo e(old('Entreprise')); ?>">
                                <?php $__errorArgs = ['Entreprise'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="form-label">Secteur d'activité <span class="required">*</span></label>
                                <select name="Secteur" class="form-select <?php $__errorArgs = ['Secteur'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                                    
                                    <?php $__currentLoopData = ['informatique'=>'Informatique ','industrie'=>'Industrie','commerce'=>'Commerce','services'=>'Services','sante'=>'Santé','education'=>'Éducation','finance'=>'Finance / Banque','autre'=>'Autre']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($val); ?>" <?php echo e(old('Secteur') == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['Secteur'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="form-label">Ville <span class="required">*</span></label>
                                <input type="text" name="Ville" class="form-input <?php $__errorArgs = ['Ville'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  value="<?php echo e(old('Ville')); ?>">
                                <?php $__errorArgs = ['Ville'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <div class="section-card">
                        <h3>Coordonnées</h3>
                        <div class="form-grid">
                            <div>
                                <label class="form-label">Email <span class="required">*</span></label>
                                <input type="email" name="Email" class="form-input <?php $__errorArgs = ['Email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  value="<?php echo e(old('Email')); ?>">
                                <?php $__errorArgs = ['Email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="form-label">Téléphone</label>
                                <div class="phone-wrapper" id="phoneWrapper">
                                    <div class="phone-country" id="phoneCountry" onclick="toggleDropdown()">
                                        <span class="phone-flag" id="selectedFlag">🇹🇳</span>
                                        <span class="phone-code" id="selectedCode">+216</span>
                                        <span class="phone-arrow" id="phoneArrow">▾</span>
                                        <div class="phone-dropdown" id="phoneDropdown">
                                            <div class="phone-search">
                                                <input type="text" id="countrySearch" placeholder="🔍 Rechercher un pays..." onclick="event.stopPropagation()" oninput="filterCountries(this.value)">
                                            </div>
                                            <div class="phone-list" id="phoneList"></div>
                                        </div>
                                    </div>
                                    <input type="tel" id="phoneNumber" class="phone-number-input"  maxlength="8" oninput="handlePhoneInput(this)">
                                    <span class="phone-counter" id="phoneCounter">0/8</span>
                                    <input type="hidden" name="Telephone" id="fullPhone" value="<?php echo e(old('Telephone')); ?>">
                                </div>
                                <div class="phone-hint info" id="phoneHint">📋 Tunisie : 8 chiffres requis</div>
                                <?php $__errorArgs = ['Telephone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>
                    </div>

                    <div class="section-card">
                        <h3>Paramètres du compte</h3>
                        <div class="form-grid">
                            <div>
                                <label class="form-label">Mot de passe <span class="required">*</span> <span class="text-gray text-xs">(min. 6 caractères)</span></label>
                                <input type="password" name="password" class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="••••••••" autocomplete="new-password">
                                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div>
                                <label class="form-label">Confirmer mot de passe <span class="required">*</span></label>
                                <input type="password" name="password_confirmation" class="form-input" placeholder="••••••••" autocomplete="new-password">
                            </div>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:flex-end;gap:12px;align-items:center;">
                        <a href="<?php echo e(route('employeur.login')); ?>" class="btn btn-secondary">Déjà un compte ? Se connecter</a>
                        <button type="submit" class="btn btn-primary" style="padding:.75rem 2rem;">🚀 Créer mon compte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
const countries = [
    { name:'Tunisie',flag:'🇹🇳',dial:'+216',digits:8,placeholder:'71 234 567'},
    { name:'Algérie',flag:'🇩🇿',dial:'+213',digits:9,placeholder:'551 234 567'},
    { name:'Maroc',flag:'🇲🇦',dial:'+212',digits:9,placeholder:'612 345 678'},
    { name:'Libye',flag:'🇱🇾',dial:'+218',digits:9,placeholder:'912 345 678'},
    { name:'Égypte',flag:'🇪🇬',dial:'+20',digits:10,placeholder:'1012 345 678'},
    { name:'France',flag:'🇫🇷',dial:'+33',digits:9,placeholder:'6 12 34 56 78'},
    { name:'Belgique',flag:'🇧🇪',dial:'+32',digits:9,placeholder:'471 23 45 67'},
    { name:'Suisse',flag:'🇨🇭',dial:'+41',digits:9,placeholder:'79 123 45 67'},
    { name:'Allemagne',flag:'🇩🇪',dial:'+49',digits:10,placeholder:'151 23456789'},
    { name:'Espagne',flag:'🇪🇸',dial:'+34',digits:9,placeholder:'612 345 678'},
    { name:'Italie',flag:'🇮🇹',dial:'+39',digits:10,placeholder:'312 345 6789'},
    { name:'Royaume-Uni',flag:'🇬🇧',dial:'+44',digits:10,placeholder:'7911 123456'},
    { name:'Canada',flag:'🇨🇦',dial:'+1',digits:10,placeholder:'416 123 4567'},
    { name:'États-Unis',flag:'🇺🇸',dial:'+1',digits:10,placeholder:'212 555 0100'},
    { name:'Arabie Saoudite',flag:'🇸🇦',dial:'+966',digits:9,placeholder:'512 345 678'},
    { name:'Émirats Arabes',flag:'🇦🇪',dial:'+971',digits:9,placeholder:'501 234 567'},
    { name:'Qatar',flag:'🇶🇦',dial:'+974',digits:8,placeholder:'3312 3456'},
    { name:'Sénégal',flag:'🇸🇳',dial:'+221',digits:9,placeholder:'70 123 45 67'},
];
let sel = countries[0], open = false;
function renderList(filter='') {
    const filtered = countries.filter(c => c.name.toLowerCase().includes(filter.toLowerCase()) || c.dial.includes(filter));
    document.getElementById('phoneList').innerHTML = filtered.map(c => `<div class="phone-option ${c.dial===sel.dial&&c.name===sel.name?'selected':''}" onclick="selectCountry(${countries.indexOf(c)},event)"><span class="phone-option-flag">${c.flag}</span><span class="phone-option-name">${c.name}</span><div class="phone-option-meta"><span class="phone-option-dial">${c.dial}</span><span class="phone-option-digits">${c.digits} chiffres</span></div></div>`).join('');
}
function selectCountry(idx,e) { e.stopPropagation(); sel=countries[idx]; document.getElementById('selectedFlag').textContent=sel.flag; document.getElementById('selectedCode').textContent=sel.dial; const input=document.getElementById('phoneNumber'); input.maxLength=sel.digits; input.placeholder=sel.placeholder; input.value=''; document.getElementById('phoneCounter').textContent=`0/${sel.digits}`; document.getElementById('phoneCounter').className='phone-counter'; document.getElementById('phoneHint').className='phone-hint info'; document.getElementById('phoneHint').textContent=`📋 ${sel.name} : ${sel.digits} chiffres requis`; document.getElementById('phoneWrapper').className='phone-wrapper'; document.getElementById('fullPhone').value=''; closeDropdown(); input.focus(); }
function handlePhoneInput(input) { input.value=input.value.replace(/\D/g,'').slice(0,sel.digits); const len=input.value.length,max=sel.digits; const counter=document.getElementById('phoneCounter'),hint=document.getElementById('phoneHint'),wrapper=document.getElementById('phoneWrapper'); counter.textContent=`${len}/${max}`; if(len===0){counter.className='phone-counter';hint.className='phone-hint info';hint.textContent=`📋 ${sel.name} : ${max} chiffres requis`;wrapper.className='phone-wrapper';document.getElementById('fullPhone').value='';}else if(len<max){counter.className='phone-counter error';hint.className='phone-hint error';hint.textContent=`⚠️ Encore ${max-len} chiffre(s) à saisir`;wrapper.className='phone-wrapper phone-error';document.getElementById('fullPhone').value='';}else{counter.className='phone-counter ok';hint.className='phone-hint ok';hint.textContent='✅ Numéro complet !';wrapper.className='phone-wrapper phone-ok';document.getElementById('fullPhone').value=sel.dial+input.value;} }
function toggleDropdown(){open=!open;document.getElementById('phoneDropdown').classList.toggle('open',open);document.getElementById('phoneArrow').classList.toggle('rotated',open);if(open){document.getElementById('countrySearch').value='';renderList();setTimeout(()=>document.getElementById('countrySearch').focus(),50);}}
function closeDropdown(){open=false;document.getElementById('phoneDropdown').classList.remove('open');document.getElementById('phoneArrow').classList.remove('rotated');}
function filterCountries(val){renderList(val);}
document.addEventListener('click',e=>{if(!document.getElementById('phoneCountry').contains(e.target))closeDropdown();});
renderList();
</script>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/employeur/auth/register.blade.php ENDPATH**/ ?>