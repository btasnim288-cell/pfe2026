
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Gestionnaire'); ?> — CV Matching</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; min-height: 100vh; color: #0f2a52; }

        /* ── Sidebar ── */
        .sidebar {
            width: 260px; position: fixed; top: 0; left: 0; height: 100vh;
            background: #ffffff;
            padding: 1.5rem; display: flex; flex-direction: column;
            box-shadow: 4px 0 20px rgba(29,86,165,.12); z-index: 50;
            border-right: 1px solid #c5d8f0;
        }
        .brand { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #c5d8f0; }
        .brand h1 { font-size: 1.3rem; font-weight: 800; color: #0f2a52; }
        .brand p  { font-size: .72rem; color: #64748b; margin-top: 3px; }
        .brand .badge-gestionnaire {
            display: inline-block; background: #dbeafe; color: #1a3a6b;
            border: 1px solid #c5d8f0; font-size: .65rem; font-weight: 700;
            padding: .15rem .5rem; border-radius: 9999px; margin-top: .35rem; letter-spacing: .05em;
        }
        .nav-section { font-size: .65rem; font-weight: 700; color: #1d56a5; letter-spacing: .1em; text-transform: uppercase; margin: 1rem 0 .4rem; }
        .nav-item {
            display: flex; align-items: center; gap: .65rem;
            padding: .7rem .9rem; border-radius: .5rem;
            color: #374151; font-size: .88rem; font-weight: 500;
            text-decoration: none; transition: all .2s; margin-bottom: .2rem;
            border: none; background: none; cursor: pointer; width: 100%; text-align: left;
        }
        .nav-item:hover  { background: #dbeafe; color: #0f2a52; transform: translateX(4px); }
        .nav-item.active { background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: #fff; box-shadow: 0 4px 12px rgba(29,86,165,.35); }
        .nav-item .ico { font-size: 1.1rem; width: 20px; text-align: center; }
        .sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid #c5d8f0; }
        .gestionnaire-info { display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem; }
        .gestionnaire-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #1d56a5, #1a3a6b);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem; color: #fff;
        }
        .gestionnaire-name { font-size: .85rem; font-weight: 600; color: #0f2a52; }

        /* ── Main ── */
        .main { margin-left: 260px; min-height: 100vh; background: #f0f4f8; }
        .topbar {
            background: #ffffff; border-bottom: 1px solid #c5d8f0;
            padding: .875rem 2rem; display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 40; box-shadow: 0 2px 8px rgba(29,86,165,.08);
        }
        .topbar h2 { font-size: 1.1rem; font-weight: 700; color: #0f2a52; }
        .topbar p  { font-size: .8rem; color: #64748b; }
        .content { padding: 2rem; }

        /* ── Alertes ── */
        .alert { padding: .875rem 1.25rem; border-radius: .5rem; margin-bottom: 1.25rem; font-size: .875rem; font-weight: 500; }
        .alert-success { background: #dbeafe; color: #1a3a6b; border-left: 4px solid #1d56a5; }
        .alert-error   { background: #fee2e2; color: #dc2626; border-left: 4px solid #ef4444; }

        /* ── Cards ── */
        .card { background: #ffffff; border: 1px solid #c5d8f0; border-radius: .75rem; padding: 1.5rem; margin-bottom: 1.5rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); }
        .card h3 { font-size: 1rem; font-weight: 700; color: #0f2a52; margin-bottom: 1rem; }

        /* ── Stats grid ── */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.25rem; margin-bottom: 1.5rem; }
        .stat-card { border-radius: .75rem; padding: 1.25rem; }
        .stat-card.indigo  { background: linear-gradient(135deg, #1d56a5, #1a3a6b); }
        .stat-card.violet  { background: linear-gradient(135deg, #2374c8, #1d56a5); }
        .stat-card.cyan    { background: linear-gradient(135deg, #5a9fd4, #2374c8); }
        .stat-card.emerald { background: linear-gradient(135deg, #f97316, #ea580c); }
        .stat-num   { font-size: 2rem; font-weight: 800; color: #fff; }
        .stat-label { font-size: .8rem; color: rgba(255,255,255,.85); margin-top: .3rem; }
        .stat-icon  { font-size: 2rem; float: right; opacity: .6; }

        /* ── Table ── */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead { background: #dbeafe; }
        th { padding: .75rem 1rem; text-align: left; font-size: .78rem; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: .05em; border-bottom: 2px solid #c5d8f0; }
        td { padding: .875rem 1rem; border-top: 1px solid #dbeafe; font-size: .875rem; color: #374151; vertical-align: middle; }
        tr:hover td { background: #f0f4f8; }

        /* ── Badges ── */
        .badge { display: inline-flex; align-items: center; padding: .2rem .65rem; border-radius: 9999px; font-size: .75rem; font-weight: 700; }
        .badge-skill { background: #1a3a6b !important; color: #ffffff !important; border: none !important; font-weight: 700 !important; }
        td { color: #1f2937 !important; }
        td span { color: inherit; }

        /* ── Boutons ── */
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; padding: .6rem 1.2rem; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .2s; font-family: inherit; }
        .btn-primary { background: linear-gradient(135deg, #2374c8, #1d56a5, #1a3a6b); color: #fff; box-shadow: 0 4px 12px rgba(29,86,165,.30); }
        .btn-primary:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(29,86,165,.45); }
        .btn-secondary { background: #dbeafe; color: #1a3a6b; border: 1px solid #c5d8f0; }
        .btn-secondary:hover { background: #c5d8f0; }
        .btn-success { background: #1d56a5; color: #fff; }
        .btn-danger  { background: #dc2626; color: #fff; }
        .btn-warning { background: #f59e0b; color: #fff; }
        .btn-sm { padding: .35rem .75rem; font-size: .78rem; }
        .btn-full { width: 100%; justify-content: center; }

        /* ── Score ── */
        .score-pill { display: inline-block; padding: .2rem .65rem; border-radius: 9999px; font-size: .8rem; font-weight: 700; }
        .score-high { background: #dbeafe; color: #1a3a6b; border: 1px solid #c5d8f0; }
        .score-mid  { background: #fef9c3; color: #854d0e; border: 1px solid #fde68a; }
        .score-low  { background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; }

        /* ── Forms ── */
        .form-label { display: block; font-size: .85rem; font-weight: 600; color: #374151; margin-bottom: .4rem; }
        .form-input, .form-select {
            width: 100%; padding: .65rem .9rem; background: #f0f4f8; border: 1.5px solid #c5d8f0;
            border-radius: .5rem; color: #0f2a52; font-size: .875rem; font-family: inherit;
        }
        .form-input:focus, .form-select:focus { outline: none; border-color: #1d56a5; box-shadow: 0 0 0 3px rgba(29,86,165,.18); }
        .invalid-feedback { color: #dc2626; font-size: .78rem; margin-top: .25rem; display: block; }

        /* ── Avatars ── */
        .av { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem; flex-shrink: 0; color: #fff; }
        .av-1 { background: linear-gradient(135deg, #1d56a5, #1a3a6b); }
        .av-2 { background: linear-gradient(135deg, #2374c8, #1d56a5); }
        .av-3 { background: linear-gradient(135deg, #5a9fd4, #2374c8); color: #0f2a52; }
        .av-4 { background: linear-gradient(135deg, #1a3a6b, #0f2a52); }

        /* ── Misc ── */
        .flex { display: flex; } .gap-2 { gap: .5rem; } .gap-3 { gap: .75rem; }
        .items-center { align-items: center; } .justify-between { justify-content: space-between; }
        .mt-4 { margin-top: 1rem; } .text-sm { font-size: .875rem; } .text-xs { font-size: .75rem; }
        .text-muted { color: #64748b; }
        .divider { border: none; border-top: 1px solid #c5d8f0; margin: 1.25rem 0; }
        .lnk { color: #1a3a6b; text-decoration: none; font-weight: 600; }
        .progress { height: 8px; background: #dbeafe; border-radius: 9999px; overflow: hidden; }
        .progress-fill { height: 100%; border-radius: 9999px; transition: width .5s; }

        /* ══ PAGINATION ══ */
        .pagination-wrap {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            margin-top: 1.25rem !important;
            padding-top: 1rem !important;
            border-top: 1px solid #dde5f0 !important;
            border-left: none !important;
            border-right: none !important;
            border-bottom: none !important;
            border-radius: 0 !important;
            background: transparent !important;
            flex-wrap: wrap !important;
            gap: .5rem !important;
        }
        .pagination-info {
            font-size: .78rem !important;
            color: #64748b !important;
        }
        .pagination-btns {
            display: flex !important;
            gap: .3rem !important;
            align-items: center !important;
            flex-wrap: wrap !important;
        }
        .pg-btn {
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            min-width: 32px !important;
            height: 32px !important;
            padding: 0 .6rem !important;
            border-radius: 6px !important;
            border: 1.5px solid #c5d8f0 !important;
            color: #1a3a6b !important;
            font-size: .8rem !important;
            font-weight: 600 !important;
            text-decoration: none !important;
            background: #ffffff !important;
            transition: all .15s !important;
            cursor: pointer !important;
        }
        .pg-btn:hover                { background: #e8f0fa !important; border-color: #1d56a5 !important; color: #1a3a6b !important; }
        .pg-btn.active               { background: #1a3a6b !important; color: #ffffff !important; border-color: #1a3a6b !important; }
        .pg-btn.disabled             { color: #c5d8f0 !important; pointer-events: none !important; background: #f8fafc !important; border-color: #e8eef6 !important; }
        .pagination-btns .pg-btn *   { color: inherit !important; }

        /* ══ OVERRIDE UNIVERSEL ══ */
        *[style*="background:#0"], *[style*="background: #0"],
        *[style*="background:#1"], *[style*="background: #1"],
        *[style*="background:#2"], *[style*="background: #2"],
        *[style*="background:#3"], *[style*="background: #3"],
        *[style*="background-color:#0"], *[style*="background-color:#1"],
        *[style*="background-color:#2"], *[style*="background-color:#3"] {
            background: #ffffff !important;
            background-color: #ffffff !important;
            border: 1px solid #c5d8f0 !important;
            color: #374151 !important;
        }
        *[style*="background:#0"] *, *[style*="background: #0"] *,
        *[style*="background:#1"] *, *[style*="background: #1"] *,
        *[style*="background:#2"] *, *[style*="background: #2"] *,
        *[style*="background:#3"] *, *[style*="background: #3"] *,
        *[style*="background-color:#0"] *, *[style*="background-color:#1"] *,
        *[style*="background-color:#2"] *, *[style*="background-color:#3"] * {
            color: #374151 !important;
        }

        .stat-card.indigo *, .stat-card.violet *, .stat-card.cyan *,
        .stat-card.emerald * { color: #ffffff !important; }
        .stat-card.indigo, .stat-card.violet, .stat-card.cyan, .stat-card.emerald { border: none !important; }

        div[style*="background:#0f172a"], div[style*="background:#1e293b"],
        div[style*="background:#1a2332"], div[style*="background:#0d1117"] {
            background: #ffffff !important; border: 1px solid #c5d8f0 !important; color: #0f2a52 !important;
        }
        div[style*="background:#0f172a"] *, div[style*="background:#1e293b"] *,
        div[style*="background:#1a2332"] * { color: #374151 !important; }

        [style*="color:#cbd5e1"], [style*="color:#e2e8f0"],
        [style*="color:#f1f5f9"], [style*="color: #e2e8f0"] { color: #374151 !important; }
        [style*="color:#818cf8"], [style*="color: #818cf8"] { color: #1a3a6b !important; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main    { margin-left: 0; }
            .stats-grid { grid-template-columns: repeat(2,1fr); }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<aside class="sidebar">
    <div class="brand">
        <h1>⚡ CV Matching</h1>
    </div>

    <p class="nav-section">Principal</p>

    
    <a href="<?php echo e(route('admin.dashboard')); ?>"
       class="nav-item <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
        <span class="ico">📊</span> Dashboard Opérationnel
    </a>

    
    <a href="https://app.powerbi.com/groups/1e56ad19-15c2-4747-84ff-7de83ee9e62c/reports/71ec710f-105c-41b3-930e-19d852d2e31b/211028b6b0994a94c533?experience=power-bi"
       target="_blank"
       class="nav-item">
        <span class="ico">📈</span> Dashboard Décisionnel
    </a>

    <p class="nav-section">Matching</p>
    <a href="<?php echo e(route('admin.matching.index')); ?>"
       class="nav-item <?php echo e(request()->routeIs('admin.matching.*') ? 'active' : ''); ?>">
        <span class="ico">🎯</span> Lancer le Matching
    </a>

    <div class="sidebar-footer">
        <div class="gestionnaire-info">
            <div class="gestionnaire-avatar">G</div>
            <div>
                <div class="gestionnaire-name">Gestionnaire</div>
            </div>
        </div>
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-secondary btn-full btn-sm">
                🚪 Déconnexion
            </button>
        </form>
    </div>
</aside>


<div class="main">
    <div class="topbar">
        <div>
            <h2><?php echo $__env->yieldContent('title', 'Dashboard'); ?></h2>
            <p><?php echo $__env->yieldContent('subtitle', ''); ?></p>
        </div>
        <div style="font-size:.8rem;color:#64748b">
            <?php echo e(now()->format('d/m/Y H:i')); ?>

        </div>
    </div>

    <div class="content">
        <?php if(session('success')): ?>
            <div class="alert alert-success">✅ <?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-error">❌ <?php echo e(session('error')); ?></div>
        <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-error">
                <ul style="margin:0;padding-left:1.2rem">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<?php echo $__env->yieldPushContent('scripts'); ?>
<script>
(function fixDarkElements() {
    const DARK_THRESHOLD = 80;

    function hexToRgb(hex) {
        hex = hex.replace(/^#/, '');
        if (hex.length === 3) hex = hex.split('').map(c => c+c).join('');
        const n = parseInt(hex, 16);
        return [(n >> 16) & 255, (n >> 8) & 255, n & 255];
    }
    function luminance(r, g, b) { return 0.299 * r + 0.587 * g + 0.114 * b; }
    function isDark(colorStr) {
        if (!colorStr) return false;
        const rgb = colorStr.match(/rgb\((\d+),\s*(\d+),\s*(\d+)\)/);
        if (rgb) return luminance(+rgb[1], +rgb[2], +rgb[3]) < DARK_THRESHOLD;
        const hex = colorStr.match(/#([0-9a-fA-F]{3,6})/);
        if (hex) { const [r,g,b] = hexToRgb(hex[1]); return luminance(r,g,b) < DARK_THRESHOLD; }
        return false;
    }
    function applyFix(el) {
        const bg = window.getComputedStyle(el).backgroundColor;
        if (bg && bg !== 'rgba(0, 0, 0, 0)' && bg !== 'transparent' && isDark(bg)) {
            el.style.setProperty('background', '#ffffff', 'important');
            el.style.setProperty('background-color', '#ffffff', 'important');
            el.style.setProperty('border', '1px solid #c5d8f0', 'important');
            el.style.setProperty('border-radius', '.75rem', 'important');
            el.querySelectorAll('*').forEach(child => {
                const cc = window.getComputedStyle(child).color;
                const cm = cc.match(/rgb\((\d+),\s*(\d+),\s*(\d+)\)/);
                if (cm && luminance(+cm[1], +cm[2], +cm[3]) > 180)
                    child.style.setProperty('color', '#374151', 'important');
            });
        }
    }

    const EXCLUDE = [
        '.sidebar', '.nav-item.active', '.btn', '.stat-card',
        '.gestionnaire-avatar', '.av',
        '.pagination-wrap', '.pagination-btns', '.pg-btn'
    ];

    function shouldExclude(el) {
        return EXCLUDE.some(sel => {
            try { return el.closest(sel) || el.matches(sel); } catch(e) { return false; }
        });
    }
    function run() {
        document.querySelectorAll('.content div, .content section, .content article, .content aside').forEach(el => {
            if (!shouldExclude(el)) applyFix(el);
        });
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run);
    else run();
    setTimeout(run, 500);
    setTimeout(run, 1500);
})();
</script>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>