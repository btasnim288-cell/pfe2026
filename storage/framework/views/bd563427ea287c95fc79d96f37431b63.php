<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'CV Match'); ?></title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; color: #1f2937; }

        .sidebar {
            width: 256px !important;
            position: fixed !important; top: 0 !important; left: 0 !important; height: 100vh !important;
            background: #fff !important; border-right: 1px solid #c5d8f0 !important;
            box-shadow: 4px 0 20px rgba(29,86,165,.12) !important;
            padding: 1.5rem !important;
            display: flex !important; flex-direction: column !important;
            z-index: 50 !important;
            overflow-y: auto !important;
        }
        .sidebar-brand { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #c5d8f0; }
        .sidebar-brand h1 { font-size: 1.3rem; font-weight: 800; color: #1a3a6b; }
        .sidebar-brand p  { font-size: .72rem; color: #6b7280; margin-top: 3px; }

        .nav-list { display: flex; flex-direction: column; gap: .35rem; flex: 1; }
        .nav-item {
            display: flex !important; align-items: center !important; gap: .65rem !important;
            padding: .7rem .9rem !important; border-radius: .5rem !important;
            color: #374151 !important; font-size: .88rem !important; font-weight: 500 !important;
            text-decoration: none !important; transition: all .2s !important;
        }
        .nav-item:hover  { background: #dbeafe !important; color: #1a3a6b !important; transform: translateX(4px) !important; }
        .nav-item.active { background: linear-gradient(135deg, #1d56a5, #1a3a6b) !important; color: #fff !important; }
        .nav-item .icon  { font-size: 1.1rem; width: 20px; text-align: center; }
        .notif-badge     { background: #ef4444; color: #fff; border-radius: 9999px; padding: .1rem .5rem; font-size: .7rem; font-weight: 700; margin-left: auto; }

        .sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid #c5d8f0; }
        .admin-info     { display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem; }
        .admin-avatar   {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #1d56a5, #1a3a6b);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem; color: #fff; flex-shrink: 0;
        }
        .admin-name { font-size: .85rem; font-weight: 600; color: #1a3a6b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; padding: .6rem 1.2rem; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .2s; font-family: inherit; }
        .btn-primary   { background: #1a3a6b; color: #fff; } .btn-primary:hover { background: #1d56a5; }
        .btn-secondary { background: #e8eef6; color: #374151; } .btn-secondary:hover { background: #d0ddf0; }
        .btn-sm   { padding: .35rem .8rem; font-size: .8rem; }
        .btn-full { width: 100%; justify-content: center; }

        .alert-success { background: #dbeafe; color: #1a3a6b; border-left: 4px solid #1d56a5; border-radius: .5rem; padding: .75rem 1rem; margin-bottom: 1rem; font-weight: 500; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; border-radius: .5rem; padding: .75rem 1rem; margin-bottom: 1rem; font-weight: 500; }

        @media (max-width: 768px) {
            .sidebar { display: none !important; }
            #main-wrapper { margin-left: 0 !important; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>🎯 CV Match</h1>
        <p>Espace Candidat</p>
    </div>

    <nav class="nav-list">
        <a href="<?php echo e(route('candidat.dashboard')); ?>"
           class="nav-item <?php echo e(request()->routeIs('candidat.dashboard') ? 'active' : ''); ?>">
            <span class="icon">📊</span> Dashboard Oprérationnel
        </a>
        <a href="<?php echo e(route('candidat.formulaire')); ?>"
           class="nav-item <?php echo e(request()->routeIs('candidat.formulaire') ? 'active' : ''); ?>">
            <span class="icon">👤</span> Mon Profil
        </a>
        <a href="/candidat/offres"
           class="nav-item <?php echo e(request()->is('candidat/offres*') ? 'active' : ''); ?>">
            <span class="icon">💼</span> Offres disponibles
        </a>
        <a href="<?php echo e(route('candidat.candidatures.index')); ?>"
           class="nav-item <?php echo e(request()->routeIs('candidat.candidatures*') ? 'active' : ''); ?>">
            <span class="icon">📋</span> Mes candidatures
        </a>
        <a href="<?php echo e(route('candidat.notifications.index')); ?>"
           class="nav-item <?php echo e(request()->routeIs('candidat.notifications*') ? 'active' : ''); ?>">
            <span class="icon">🔔</span> Notifications
            <?php
                $candidat   = Auth::guard('candidat')->user();
                $candidatId = $candidat->ID ?? $candidat->id;
                $unread     = \Illuminate\Support\Facades\DB::table('notifications')
                                ->where('candidat_id', $candidatId)
                                ->where('lu', 0)
                                ->count();
            ?>
            <?php if($unread > 0): ?>
                <span class="notif-badge"><?php echo e($unread); ?></span>
            <?php endif; ?>
        </a>
    </nav>

    <div class="sidebar-footer">
        <?php
            $candidat  = Auth::guard('candidat')->user();
            $nom       = trim(($candidat->Prenom ?? '') . ' ' . ($candidat->Nom ?? ''));
            $initiales = strtoupper(substr($candidat->Prenom ?? '?', 0, 1) . substr($candidat->Nom ?? '', 0, 1));
        ?>
        <div class="admin-info">
            <div class="admin-avatar"><?php echo e($initiales); ?></div>
            <div class="admin-name"><?php echo e($nom); ?></div>
        </div>
        <form method="POST" action="<?php echo e(route('candidat.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-secondary btn-full btn-sm">
                🚪 Déconnexion
            </button>
        </form>
    </div>
</aside>


<div id="main-wrapper" style="margin-left:256px !important; min-height:100vh; display:flex; flex-direction:column;">

    
    <div style="background:#fff; border-bottom:1px solid #c5d8f0; padding:.875rem 2rem; display:flex; justify-content:space-between; align-items:center; position:sticky; top:0; z-index:40; box-shadow:0 2px 8px rgba(29,86,165,.08);">
        <div>
            <h2 style="font-size:1.1rem; font-weight:700; color:#1a3a6b; margin:0;"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h2>
            <p style="font-size:.8rem; color:#6b7280; margin:0;"><?php echo $__env->yieldContent('subtitle', ''); ?></p>
        </div>
        <div style="font-size:.8rem; color:#64748b;">
            <?php echo e(now()->format('d/m/Y H:i')); ?>

        </div>
    </div>

    
    <main style="padding:2rem; flex:1;">
        <?php if(session('success')): ?>
            <div class="alert-success">✅ <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert-error">❌ <?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/candidat/layouts/app.blade.php ENDPATH**/ ?>