<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Connexion Candidat — ATCT</title>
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
        .auth-sidebar { width:260px; background:#fff; border-right:1px solid #dce3f0; padding:24px 16px; display:flex; flex-direction:column; flex-shrink:0; }
        .sidebar-brand { font-size:16px; font-weight:800; color:#1a3a6b; margin-bottom:20px; padding-bottom:12px; border-bottom:2px solid #e07320; display:flex; align-items:center; gap:8px; }
        .nav-list { display:flex; flex-direction:column; gap:4px; flex:1; }
        .nav-item { display:flex; align-items:center; gap:8px; padding:11px 14px; border-radius:8px; font-size:13px; font-weight:600; color:#555; text-decoration:none; transition:all .2s; }
        .nav-item:hover { background:#f0f4ff; color:#1a3a6b; }
        .nav-item.active { background:#1a3a6b; color:#fff; }
        .auth-main { flex:1; display:flex; align-items:center; justify-content:center; padding:40px 20px; background:linear-gradient(135deg,#f0f4ff 0%,#f8faff 50%,#fff8f0 100%); }
        .auth-card { background:#fff; border-radius:16px; box-shadow:0 8px 40px rgba(26,58,107,.12); width:100%; max-width:460px; overflow:hidden; }
        .auth-header { background:#1a3a6b; padding:28px 32px; }
        .auth-header h2 { font-size:22px; font-weight:800; color:#fff; margin-bottom:4px; }
        .auth-header p { color:rgba(255,255,255,.6); font-size:13px; }
        .auth-body { padding:32px; }
        .type-badge { display:inline-flex; align-items:center; gap:6px; background:#f0f4ff; border:1.5px solid #dce3f0; border-radius:20px; padding:5px 14px; font-size:11.5px; font-weight:700; color:#1a3a6b; margin-bottom:20px; }
        .alert { padding:11px 16px; border-radius:8px; font-size:13px; margin-bottom:18px; border-left:4px solid; }
        .alert-success { background:#f0fff4; border-color:#1a6b3a; color:#1a6b3a; }
        .alert-error { background:#fff0f0; border-color:#e07320; color:#c0392b; }
        .alert ul { padding-left:16px; margin:0; }
        .form-group { margin-bottom:18px; }
        .form-label { display:block; font-size:13px; font-weight:700; color:#1a2040; margin-bottom:7px; }
        .form-input { width:100%; padding:11px 14px; border:1.5px solid #dce3f0; border-radius:8px; font-size:13.5px; font-family:inherit; color:#1a2040; background:#f8faff; outline:none; transition:all .2s; }
        .form-input:focus { border-color:#1a3a6b; background:#fff; box-shadow:0 0 0 3px rgba(26,58,107,.08); }
        .form-input.is-invalid { border-color:#e07320; background:#fff8f4; }
        .invalid-feedback { color:#e07320; font-size:12px; margin-top:5px; display:block; font-weight:600; }
        input[type="checkbox"] { accent-color:#1a3a6b; }
        .check-row { display:flex; align-items:center; justify-content:space-between; margin:16px 0 20px; }
        .check-wrap { display:flex; align-items:center; gap:7px; font-size:12.5px; color:#666; cursor:pointer; }
        .lnk { color:#e07320; text-decoration:none; font-size:12.5px; font-weight:700; }
        .lnk:hover { text-decoration:underline; }
        .btn-connect { width:100%; padding:13px; background:#1a3a6b; color:#fff; border:none; border-radius:9px; font-size:14px; font-weight:700; cursor:pointer; font-family:inherit; transition:all .2s; letter-spacing:.3px; }
        .btn-connect:hover { background:#0f2550; box-shadow:0 4px 16px rgba(26,58,107,.3); transform:translateY(-1px); }
        .divider { border:none; border-top:1px solid #eee; margin:22px 0; }
        .text-center { text-align:center; font-size:13px; color:#888; }
        .text-center a { color:#1a3a6b; font-weight:700; text-decoration:none; display:block; margin-top:4px; }
        .text-center a:hover { color:#e07320; }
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
    <a href="<?php echo e(route('admin.login')); ?>"     class="tab-btn a">⚙️ Gestionnaire </a>
</div>



    <div class="auth-main">
        <div class="auth-card">
            <div class="auth-header">
                <h2>🔐 Connexion Candidat</h2>
                <p>Accédez à votre espace personnel ATCT</p>
            </div>
            <div class="auth-body">
                <div class="type-badge">👤 Espace Candidat</div>

                <?php if(session('success')): ?>
                    <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <?php if($errors->any()): ?>
                    <div class="alert alert-error">
                        <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('candidat.login')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label class="form-label">📧 Email</label>
                        <input type="email" name="email" class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  value="<?php echo e(old('email')); ?>" autocomplete="email" autofocus>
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
                        <label class="form-label">🔒 Mot de passe</label>
                        <input type="password" name="password" class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"  autocomplete="current-password">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="check-row">
                        <label class="check-wrap">
                            <input type="checkbox" name="remember" value="1" <?php echo e(old('remember') ? 'checked' : ''); ?>> Se souvenir de moi
                        </label>
                        <a href="<?php echo e(route('candidat.password.request')); ?>" class="lnk">Mot de passe oublié ?</a>
                    </div>
                    <button type="submit" class="btn-connect">Se connecter</button>
                </form>

                <hr class="divider">
                <div class="text-center">
                    Pas encore de compte ?
                    <a href="<?php echo e(route('candidat.register')); ?>">Créer un compte candidat →</a>
                </div>
                <?php if(session('debug')): ?>
    <div style="background:red; color:white; padding:10px; font-size:18px">
        <?php echo e(session('debug')); ?>

    </div>
<?php endif; ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/auth/login.blade.php ENDPATH**/ ?>