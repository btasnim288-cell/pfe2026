
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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

        .auth-card   { background: #fff; border-radius: .75rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,.15); overflow: hidden; width: 100%; max-width: 28rem; }
        .auth-header { background: linear-gradient(135deg, #1a2d5a 0%, #1e3a6e 60%, #2a4f8f 100%); padding: 1.5rem; }
        .auth-header h2 { font-size: 1.6rem; font-weight: 700; color: #fff; }
        .auth-header p  { color: #a0c4e8; margin-top: .3rem; font-size: .9rem; }
        .auth-body   { padding: 1.75rem; }

        .back-link       { display: inline-flex; align-items: center; gap: 6px; color: #6b7280; font-size: .875rem; text-decoration: none; margin-bottom: 1.5rem; transition: color .2s; }
        .back-link:hover { color: #1e3a6e; }

        .description { color: #6b7280; font-size: .9rem; line-height: 1.6; margin-bottom: 1.5rem; }

        .alert         { padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1rem; font-size: .9rem; font-weight: 500; }
       .alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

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

        .divider { border: none; border-top: 1px solid #e5e7eb; margin: 1.25rem 0; }
        .lnk       { color: #1e3a6e; text-decoration: none; font-weight: 600; }
        .lnk:hover { color: #2a4f8f; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="auth-card">
        <div class="auth-header">
            <h2>🔑 Mot de passe oublié ?</h2>
            <p>Réinitialisez votre mot de passe</p>
        </div>
        <div class="auth-body">

            <a href="<?php echo e(route('candidat.login')); ?>" class="back-link">← Retour à la connexion</a>

            <?php if(session('status')): ?>
                <div class="alert alert-success">✓ <?php echo e(session('status')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div><?php echo e($e); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <p class="description">
                Saisissez votre adresse email et nous vous enverrons un lien pour réinitialiser votre mot de passe.
            </p>

            <form method="POST" action="<?php echo e(route('candidat.password.email')); ?>">
                <?php echo csrf_field(); ?>
                <div style="margin-bottom:.5rem">
                    <label class="form-label">📧 Adresse email</label>
                    <input type="email" name="email"
                        class="form-input <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                        value="<?php echo e(old('email')); ?>"
                        placeholder="votre@email.com"
                        required autofocus>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <button type="submit" class="btn-gradient">
                    📨 Envoyer le lien de réinitialisation
                </button>
            </form>

            <div class="divider"></div>
            <p style="text-align:center; color:#6b7280; font-size:.875rem;">
                Pas encore de compte ?
                <a href="<?php echo e(route('candidat.register')); ?>" class="lnk">S'inscrire</a>
            </p>

        </div>
    </div>

</body>
</html><?php /**PATH C:\wamp64\www\bi\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>