
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — ATCT</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet"/>
    <style>
        *,*::before,*::after { box-sizing:border-box; margin:0; padding:0; }
        body {
            font-family:'Open Sans',sans-serif;
            background:#f4f6fa;
            background-image:
                radial-gradient(ellipse at 20% 20%, rgba(26,58,107,.08) 0%, transparent 55%),
                radial-gradient(ellipse at 80% 80%, rgba(224,115,32,.06) 0%, transparent 55%);
            min-height:100vh;
            display:flex; align-items:center; justify-content:center;
            padding:1.5rem;
            flex-direction:column;
            gap:20px;
        }
        .login-wrap { width:100%; max-width:440px; }
        .logo { text-align:center; margin-bottom:24px; }
        .logo-icon {
            width:70px; height:70px; border-radius:16px;
            background:linear-gradient(135deg, #1a3a6b, #2856a3);
            display:flex; align-items:center; justify-content:center;
            font-size:30px; margin:0 auto 12px;
            box-shadow:0 8px 24px rgba(26,58,107,.3), 0 0 0 6px rgba(26,58,107,.08);
        }
        .logo h1 { font-size:22px; font-weight:800; color:#1a3a6b; margin-bottom:6px; }
        .logo-badge {
            font-size:11px; font-weight:800; letter-spacing:2px;
            color:#e07320; background:#fff4ec; border:1px solid #f0c898;
            display:inline-block; padding:4px 16px; border-radius:20px;
        }
        .card { background:#fff; border-radius:20px; overflow:hidden; box-shadow:0 12px 40px rgba(26,58,107,.14); }
        .card-header { background:#1a3a6b; padding:28px 32px; }
        .card-header h2 { font-size:22px; font-weight:800; color:#fff; margin-bottom:4px; }
        .card-header p { font-size:13px; color:rgba(255,255,255,.6); font-weight:500; }
        .card-body { padding:32px; }
        .alert { padding:11px 16px; border-radius:8px; font-size:13px; margin-bottom:18px; border-left:4px solid; }
        .alert-error { background:#fff0f0; border-color:#e07320; color:#c0392b; }
        .alert-success { background:#f0fff4; border-color:#1a6b3a; color:#1a6b3a; }
        .form-group { margin-bottom:18px; }
        .form-label { display:block; font-size:13px; font-weight:700; color:#1a2040; margin-bottom:7px; }
        .form-input {
            width:100%; padding:11px 14px;
            background:#f8faff; border:1.5px solid #dce3f0; border-radius:8px;
            color:#1a2040; font-size:13.5px; font-family:inherit;
            transition:all .2s; outline:none;
        }
        .form-input:focus { border-color:#1a3a6b; box-shadow:0 0 0 3px rgba(26,58,107,.08); background:#fff; }
        .form-input::placeholder { color:#aab4cc; }
        .form-input.is-invalid { border-color:#e07320; background:#fff8f4; }
        .err-msg { color:#e07320; font-size:12px; margin-top:5px; display:block; font-weight:600; }
        .check-row { display:flex; align-items:center; margin-bottom:22px; }
        .check-wrap { display:flex; align-items:center; gap:7px; font-size:12.5px; color:#666; cursor:pointer; font-weight:600; }
        .check-wrap input { accent-color:#1a3a6b; width:15px; height:15px; }
        .btn-submit {
            width:100%; padding:13px;
            background:#1a3a6b;
            color:#fff; border:none; border-radius:9px;
            font-size:14px; font-weight:800; cursor:pointer;
            transition:all .2s; font-family:inherit; letter-spacing:.3px;
            box-shadow:0 4px 14px rgba(26,58,107,.3);
        }
        .btn-submit:hover { background:#0f2550; transform:translateY(-2px); box-shadow:0 6px 20px rgba(26,58,107,.4); }
        .btn-submit:active { transform:scale(.98); }
        .back-link { text-align:center; font-size:12.5px; color:#8890aa; font-weight:600; }
        .back-link a { color:#1a3a6b; text-decoration:none; font-weight:700; }
        .back-link a:hover { color:#e07320; }
        .tabs-bar { background:#1a3a6b; display:flex; align-items:stretch; width:100%; border-radius:10px; overflow:hidden; margin-bottom:20px; }
        .tab-btn { flex:1; height:40px; color:rgba(255,255,255,.65); font-size:12px; font-weight:700; display:flex; align-items:center; justify-content:center; gap:5px; text-decoration:none; transition:.15s; border-right:1px solid rgba(255,255,255,.12); }
        .tab-btn:last-child { border-right:none; }
        .tab-btn:hover { background:rgba(255,255,255,.1); color:#fff; }
        .tab-btn.active-tab { background:#e07320; color:#fff; }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="logo">
      
        <div class="logo-badge">ESPACE Gestionnaire </div>
    </div>

    <div class="tabs-bar">
        <a href="<?php echo e(route('candidat.login')); ?>"  class="tab-btn">👤 Candidat</a>
        <a href="<?php echo e(route('employeur.login')); ?>" class="tab-btn">🏢 Employeur</a>
        <a href="<?php echo e(route('admin.login')); ?>"     class="tab-btn active-tab">⚙️ Gestionnaire</a>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>⚙️ Connexion Gestionnaire</h2>
            <p>Accès réservé aux Gestionnaires ATCT</p>
        </div>

        <div class="card-body">

            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php echo e($e); ?><br><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('admin.login.post')); ?>">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label">📧 Email Gestionnaire </label>
                    <input type="email" name="email"
                           class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="admin@cvmatching.com"
                           value="<?php echo e(old('email', 'admin@cvmatching.com')); ?>"
                           autocomplete="email" autofocus>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="err-msg"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label">🔒 Mot de passe</label>
                    <input type="password" name="password"
                           class="form-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           placeholder="••••••••"
                           value="admin123"
                           autocomplete="current-password">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="err-msg"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit" class="btn-submit">
                    🚀 Accéder au panneau Gestionnaire
                </button>
            </form>

            <div style="margin-top:20px;background:#f0f4ff;border:1.5px dashed #c5d8f0;border-radius:10px;padding:12px 16px;font-size:12px;color:#1a3a6b;">
                <div style="font-weight:700;margin-bottom:6px;">🔑 Identifiants de connexion</div>
                <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                    <span style="color:#6b7280;">Email :</span>
                    <span style="font-weight:700;cursor:pointer;text-decoration:underline dotted;" onclick="document.querySelector('[name=email]').value='admin@cvmatching.com'">admin@cvmatching.com</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:#6b7280;">Mot de passe :</span>
                    <span style="font-weight:700;cursor:pointer;text-decoration:underline dotted;" onclick="document.querySelector('[name=password]').value='admin123'">admin123</span>
                </div>
                <div style="font-size:11px;color:#9ca3af;margin-top:6px;">💡 Cliquez sur les valeurs pour les remplir automatiquement</div>
            </div>

        </div>
    </div>

    <div class="back-link" style="margin-top:16px;">
        <a href="<?php echo e(url('/')); ?>">← Retour à l'accueil</a>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>