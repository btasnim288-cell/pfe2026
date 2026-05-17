<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'CV Matching'); ?> — Espace Employeur</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f0f4f8; min-height: 100vh; color: #1f2937; }
        .app-wrap { display: flex; min-height: 100vh; }

        /* ══ SIDEBAR ══ */
        .sidebar { width: 256px; flex-shrink: 0; background: #fff; box-shadow: 4px 0 20px rgba(29,86,165,.12); padding: 1.5rem; position: fixed; top:0; left:0; height:100vh; overflow-y: auto; z-index: 50; display: flex; flex-direction: column; border-right: 1px solid #c5d8f0; }
        .sidebar-brand { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #c5d8f0; }
        .sidebar-brand h1 { font-size: 1.5rem; font-weight: 700; color: #1a3a6b; }
        .sidebar-brand p  { font-size: .78rem; color: #6b7280; margin-top: 2px; }
        .nav-list { display: flex; flex-direction: column; gap: .35rem; flex: 1; }
        .nav-item { display: flex; align-items: center; gap: .6rem; padding: .75rem 1rem; border-radius: .5rem; font-size: .9rem; font-weight: 600; color: #374151; text-decoration: none; transition: all .3s; border: none; background: none; cursor: pointer; width: 100%; text-align: left; }
        .nav-item:hover  { transform: translateX(5px); background: #dbeafe; color: #1a3a6b; }
        .nav-item.active { background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: #fff; box-shadow: 0 4px 12px rgba(29,86,165,.35); }
        .sidebar-tip { margin-top: auto; background: #dbeafe; border-radius: .5rem; padding: 1rem; border: 1px solid #c5d8f0; }
        .sidebar-tip .tip-title { font-size: .7rem; font-weight: 700; color: #1a3a6b; margin-bottom: .25rem; }
        .sidebar-tip p { font-size: .72rem; color: #374151; }

        /* ══ MAIN ══ */
        .main { margin-left: 256px; flex: 1; padding: 2rem; }

        /* ══ ALERTS ══ */
        .alert { padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1.25rem; font-size: .9rem; font-weight: 500; }
        .alert-success { background: #dbeafe; color: #1a3a6b; border-left: 4px solid #1d56a5; }
        .alert-error   { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
        .alert ul { margin:0; padding-left:1.2rem; }

        /* ══ PAGE HEADER ══ */
        .page-header { background: #fff; border-radius: .75rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); padding: 1.5rem; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; border: 1px solid #c5d8f0; }
        .page-header h2 { font-size: 1.875rem; font-weight: 700; color: #1a3a6b; }
        .page-header p  { color: #6b7280; margin-top: .15rem; font-size: .9rem; }

        /* ══ STATS ══ */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem; margin-bottom: 1.5rem; }
        .stat-card { border-radius: .75rem; padding: 1.5rem; }
        .stat-card.blue      { background: #1a3a6b; }
        .stat-card.blue-mid  { background: #1d56a5; }
        .stat-card.blue-light{ background: #2374c8; }
        .stat-card.green     { background: #1d56a5; }
        .stat-card.purple    { background: #2374c8; }
        .stat-card.orange    { background: #e8720c; }
        .stat-num { font-size: 2.25rem; font-weight: 700; color: #fff; }
        .stat-label { font-size: .875rem; margin-top: .5rem; font-weight: 500; color: rgba(255,255,255,.85); }

        /* ══ CARDS ══ */
        .card { background: #fff; border-radius: .75rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid #c5d8f0; }
        .card > h3 { font-size: 1.2rem; font-weight: 700; color: #1a3a6b; margin-bottom: 1rem; }

        /* ══ FORMS ══ */
        .section-card { background: #f8fafc; border-radius: .75rem; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid #c5d8f0; }
        .section-card h3 { font-size: 1.05rem; font-weight: 700; color: #111827; margin-bottom: 1rem; }
        .form-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        .form-full  { grid-column: 1 / -1; }
        .form-group { margin-bottom: 0; }
        .form-label { display: block; font-size: .875rem; font-weight: 600; color: #111827; margin-bottom: .4rem; }
        .form-input, .form-select, .form-textarea { width: 100%; padding: .625rem .875rem; border: 1px solid #c5d8f0; border-radius: .5rem; font-size: .875rem; font-family: inherit; color: #111827; background: #fff; transition: all .2s; }
        .form-input:focus, .form-select:focus, .form-textarea:focus { outline: none; border-color: #1d56a5; box-shadow: 0 0 0 3px rgba(29,86,165,.15); }
        .form-input.is-invalid, .form-select.is-invalid { border-color: #ef4444; }
        .invalid-feedback { color: #ef4444; font-size: .78rem; margin-top: .25rem; display: block; }
        .form-textarea { resize: vertical; }
        .form-hint { font-size: .73rem; color: #6b7280; margin-top: .3rem; }

        /* ══ TAGS ══ */
        .tag { display: inline-flex; align-items: center; gap: 5px; padding: 5px 11px; background: #dbeafe; color: #1a3a6b; border-radius: 20px; font-size: .8rem; font-weight: 500; }
        .tag-rm { cursor: pointer; font-weight: 700; border: none; background: none; color: #1a3a6b; font-size: 1rem; padding: 0; line-height: 1; }
        .tags-box { display: flex; flex-wrap: wrap; gap: .4rem; margin-top: .5rem; min-height: 2rem; }

        /* ══ BUTTONS ══ */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; padding: .625rem 1.25rem; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .2s; white-space: nowrap; font-family: inherit; }
        .btn:active { transform: scale(.98); }
        .btn-primary   { background: #1a3a6b; color: #fff; } .btn-primary:hover   { background: #1d56a5; }
        .btn-gradient  { background: #1a3a6b; color: #fff; } .btn-gradient:hover  { background: #1d56a5; box-shadow: 0 10px 15px -3px rgba(0,0,0,.15); }
        .btn-secondary { background: #e8eef6; color: #374151; } .btn-secondary:hover { background: #d0ddf0; }
        .btn-danger    { background: #fee2e2; color: #b91c1c; } .btn-danger:hover    { background: #fecaca; }
        .btn-blue      { background: #1a3a6b; color: #fff; }   .btn-blue:hover      { background: #1d56a5; }
        .btn-green     { background: #1a3a6b; color: #fff; }   .btn-green:hover     { background: #1d56a5; }
        .btn-sm   { padding: .35rem .8rem; font-size: .8rem; }
        .btn-full { width: 100%; justify-content: center; }

        /* ══ TABLE ══ */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #f0f4f8; }
        th { padding: .75rem 1rem; text-align: left; font-size: .78rem; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: .04em; border-bottom: 2px solid #c5d8f0; }
        td { padding: .75rem 1rem; border-top: 1px solid #e8eef6; font-size: .875rem; color: #374151; vertical-align: middle; }
        tr:hover td { background: #f7faff; }

        /* ══ BADGES ══ */
        .badge { display: inline-flex; align-items: center; padding: .2rem .65rem; border-radius: 9999px; font-size: .75rem; font-weight: 600; }
        .badge-green  { background: #dbeafe; color: #1a3a6b; border: 1px solid #c5d8f0; }
        .badge-blue   { background: #dbeafe; color: #1a3a6b; border: 1px solid #c5d8f0; }
        .badge-yellow { background: #fef9c3; color: #713f12; }
        .badge-red    { background: #fee2e2; color: #991b1b; }
        .badge-gray   { background: #f3f4f6; color: #374151; }

        /* ══ QUICK ACTIONS ══ */
        .quick-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 1rem; }
        .quick-card { background: #fff; border-radius: .75rem; padding: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,.07); display: flex; flex-direction: column; align-items: center; gap: .75rem; text-decoration: none; color: inherit; transition: all .2s; border: 2px solid transparent; text-align: center; }
        .quick-card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px -5px rgba(29,86,165,.15); border-color: #c5d8f0; }
        .quick-card h4 { font-size: .9rem; font-weight: 700; color: #1a3a6b; }
        .quick-card p  { font-size: .78rem; color: #6b7280; }
        .quick-icon { font-size: 2rem; width: 3.5rem; height: 3.5rem; display: flex; align-items: center; justify-content: center; border-radius: .75rem; }
        .quick-icon.indigo  { background: #dbeafe; }
        .quick-icon.blue    { background: #bfdbfe; }
        .quick-icon.emerald { background: #dbeafe; }
        .quick-icon.sky     { background: #e0f2fe; }

        /* ══ FILTERS ══ */
        .filters-bar { background: #fff; border-radius: .75rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); padding: 1rem 1.5rem; margin-bottom: 1.25rem; display: flex; gap: 1rem; align-items: center; flex-wrap: wrap; border: 1px solid #c5d8f0; }
        .filters-bar label { font-size: .8rem; font-weight: 600; color: #374151; }
        .filter-select { padding: .5rem .75rem; border: 1px solid #c5d8f0; border-radius: .5rem; font-size: .875rem; font-family: inherit; }
        .filter-input  { padding: .5rem .75rem; border: 1px solid #c5d8f0; border-radius: .5rem; font-size: .875rem; font-family: inherit; }

        /* ══ CANDIDATES ══ */
        .cand-card { background: #fff; border-radius: .75rem; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); border: 2px solid; transition: all .3s; }
        .cand-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(29,86,165,.15); }
        .cand-card.high { border-color: #93c5fd; } .cand-card.mid { border-color: #fde047; } .cand-card.low { border-color: #fca5a5; }
        .cand-inner { display: flex; align-items: flex-start; justify-content: space-between; gap: 1rem; }
        .cand-left  { display: flex; gap: 1rem; flex: 1; }
        .cand-avatar { width: 3.5rem; height: 3.5rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: 700; flex-shrink: 0; }
        .av-green  { background: #dbeafe; color: #1a3a6b; }
        .av-blue   { background: #bfdbfe; color: #1a3a6b; }
        .av-purple { background: #c7d2fe; color: #1a3a6b; }
        .av-orange { background: #fed7aa; color: #7c2d12; }
        .av-pink   { background: #fbcfe8; color: #831843; }
        .cand-body h3 { font-size: 1rem; font-weight: 700; color: #111827; }
        .cand-header  { display: flex; align-items: center; gap: .65rem; flex-wrap: wrap; margin-bottom: .3rem; }
        .cand-details { font-size: .82rem; color: #4b5563; margin-bottom: .5rem; }
        .cand-skills  { display: flex; flex-wrap: wrap; gap: .3rem; }
        .skill-tag    { background: #dbeafe; color: #1a3a6b; padding: .15rem .5rem; border-radius: .25rem; font-size: .75rem; font-weight: 500; }

        /* ══ AUTH ══ */
        .auth-wrap { min-height: 100vh; display: flex; background: #f0f4f8; }
        .auth-sidebar { width: 256px; background: #fff; box-shadow: 4px 0 20px rgba(29,86,165,.12); padding: 1.5rem; display: flex; flex-direction: column; flex-shrink: 0; }
        .auth-main { flex: 1; display: flex; align-items: center; justify-content: center; padding: 2rem; }
        .auth-card { background: #fff; border-radius: .75rem; box-shadow: 0 25px 50px -12px rgba(0,0,0,.25); overflow: hidden; width: 100%; }
        .auth-card.sm { max-width: 28rem; } .auth-card.lg { max-width: 56rem; }
        .auth-header { background: #1a3a6b; padding: 1.5rem; }
        .auth-header h2 { font-size: 1.6rem; font-weight: 700; color: #fff; }
        .auth-header p  { color: #bfdbfe; margin-top: .3rem; font-size: .9rem; }
        .auth-body { padding: 1.75rem; }

        /* ══ EMPTY STATE ══ */
        .empty { text-align: center; padding: 4rem 2rem; color: #6b7280; }
        .empty .ico { font-size: 3rem; margin-bottom: 1rem; }
        .empty h3 { font-size: 1.1rem; font-weight: 700; color: #374151; margin-bottom: .4rem; }

        /* ══ UTILITIES ══ */
        .flex { display: flex; } .items-center { align-items: center; } .justify-between { justify-content: space-between; } .justify-end { justify-content: flex-end; }
        .gap-2 { gap: .5rem; } .gap-3 { gap: .75rem; }
        .mt-4 { margin-top: 1rem; } .mt-6 { margin-top: 1.5rem; }
        .mb-0 { margin-bottom: 0; } .mb-4 { margin-bottom: 1rem; }
        .text-sm { font-size: .875rem; } .text-xs { font-size: .75rem; }
        .text-gray { color: #6b7280; } .text-center { text-align: center; } .font-bold { font-weight: 700; }
        .lnk { color: #1d56a5; text-decoration: none; font-weight: 600; } .lnk:hover { text-decoration: underline; }
        .divider { border: none; border-top: 1px solid #e8eef6; margin: 1.25rem 0; }
        .check-row { display: flex; align-items: center; justify-content: space-between; margin: 1rem 0; }
        .check-wrap { display: flex; align-items: center; gap: .5rem; font-size: .875rem; color: #4b5563; }
        .required { color: #dc2626; }
        input[type="checkbox"] { accent-color: #1d56a5; }

        /* ══ RESPONSIVE ══ */
        @media (max-width: 1024px) { .stats-grid { grid-template-columns: repeat(2,1fr); } .quick-grid { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 768px) {
            .sidebar { display: none; } .main { margin-left: 0; }
            .form-grid { grid-template-columns: 1fr; } .quick-grid { grid-column: 1fr; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="app-wrap">

    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>🎯 CVMatch</h1>
            
        </div>
        <nav class="nav-list">
            <a href="<?php echo e(route('employeur.dashboard')); ?>"
               class="nav-item <?php echo e(request()->routeIs('employeur.dashboard') ? 'active' : ''); ?>">
               🏠 Dashboard
            </a>
            <a href="<?php echo e(route('employeur.offres.index')); ?>"
               class="nav-item <?php echo e(request()->routeIs('employeur.offres.*') ? 'active' : ''); ?>">
               📋 Mes offres
            </a>
            <a href="<?php echo e(route('employeur.candidats.index')); ?>"
               class="nav-item <?php echo e(request()->routeIs('employeur.candidats.*') ? 'active' : ''); ?>">
               👥 Candidats
            </a>
        </nav>
      
        <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid #c5d8f0">
            <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:.75rem">
                <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#1d56a5,#1a3a6b);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;color:#fff;flex-shrink:0">
                    <?php echo e(strtoupper(substr(Auth::guard('employeur')->user()->Entreprise ?? 'E', 0, 1))); ?>

                </div>
                <div style="font-size:.85rem;font-weight:600;color:#1a3a6b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap">
                    <?php echo e(Auth::guard('employeur')->user()->Entreprise ?? 'Entreprise'); ?>

                </div>
            </div>
            <form method="POST" action="<?php echo e(route('employeur.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-secondary btn-full btn-sm">
                    🚪 Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <main class="main">
        <?php if(session('success')): ?>
            <div class="alert alert-success"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/employeur/layouts/app.blade.php ENDPATH**/ ?>