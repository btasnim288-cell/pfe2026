

<?php $__env->startSection('title', 'Dashboard Gestionnaire'); ?>
<?php $__env->startSection('subtitle', 'Vue globale de la plateforme'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    /* ── Palette bleue ATCT ───────────────────────────────────────── */
    :root {
        --blue-dark:   #1a3a6b;
        --blue-mid:    #1d56a5;
        --blue-light:  #2374c8;
        --orange:      #e8720c;
        --orange-soft: #fff3cd;
        --bg-page:     #f0f4f8;
        --bg-card:     #ffffff;
        --border:      #dde5f0;
        --text-main:   #1a3a6b;
        --text-muted:  #64748b;
        --pill-bg:     #e8f0fa;
        --pill-text:   #1d56a5;
    }

    /* ── Grille de stats ─────────────────────────────────────────── */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .stat-card {
        background: var(--blue-dark);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        border-bottom: 4px solid rgba(0,0,0,0.18);
        transition: transform .15s;
    }
    .stat-card:hover { transform: translateY(-2px); }

    .stat-card.indigo  { background: var(--blue-dark); }
    .stat-card.violet  { background: var(--blue-mid); }
    .stat-card.cyan    { background: var(--blue-light); }
    .stat-card.emerald { background: var(--orange); }

    .stat-icon { font-size: 2rem; opacity: .9; }
    .stat-num  { font-size: 2rem; font-weight: 700; color: #fff; line-height: 1; }
    .stat-label{ font-size: .75rem; color: rgba(255,255,255,.75); margin-top: 2px; }

    /* ── Alerte offres ───────────────────────────────────────────── */
    .alert-offres {
        background: var(--orange-soft);
        border-left: 4px solid var(--orange);
        border-radius: 8px;
        padding: 1rem 1.25rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    .alert-offres h3 { margin: 0; color: var(--orange); font-size: .9rem; }
    .alert-offres p  { color: #6b4c00; margin: .35rem 0 0; font-size: .82rem; }
    .alert-offres strong { color: var(--orange); font-size: 1.1rem; }

    /* ── Cards ───────────────────────────────────────────────────── */
    .card {
        background: var(--bg-card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
    }
    .card h3 { font-size: .9rem; font-weight: 600; color: var(--text-main); margin-bottom: 1rem; }

    /* ── Progress bars ───────────────────────────────────────────── */
    .progress { background: #e8eef6; border-radius: 99px; height: 6px; }
    .progress-fill { height: 6px; border-radius: 99px; }

    /* ── Avatars candidats ───────────────────────────────────────── */
    .av {
        width: 34px; height: 34px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: .7rem; font-weight: 700; color: #fff; flex-shrink: 0;
    }
    .av-1 { background: var(--blue-dark); }
    .av-2 { background: var(--blue-mid); }
    .av-3 { background: var(--orange); }
    .av-4 { background: var(--blue-light); }

    /* ── Score pills ─────────────────────────────────────────────── */
    .score-pill          { background: var(--pill-bg); color: var(--pill-text); font-size: .72rem; font-weight: 700; padding: 2px 8px; border-radius: 99px; }
    .score-pill.score-high { background: #d1fae5; color: #065f46; }
    .score-pill.score-mid  { background: #fef3c7; color: #92400e; }
    .score-pill.score-low  { background: #fee2e2; color: #991b1b; }

    /* ── Boutons ─────────────────────────────────────────────────── */
    .btn { display: inline-flex; align-items: center; gap: .35rem; padding: .45rem .9rem; border-radius: 7px; font-size: .8rem; font-weight: 600; border: none; cursor: pointer; text-decoration: none; }
    .btn-primary { background: var(--blue-dark); color: #fff; }
    .btn-primary:hover { background: var(--blue-mid); color: #fff; }
    .btn-warning { background: var(--orange); color: #fff; }
    .btn-warning:hover { background: #cf6009; color: #fff; }
    .btn-sm { font-size: .75rem; padding: .35rem .75rem; }

    /* ── Tableau ─────────────────────────────────────────────────── */
    .table-wrap { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; font-size: .82rem; }
    thead th {
        text-align: left; font-size: .7rem; font-weight: 600; letter-spacing: .05em;
        color: var(--blue-dark); background: var(--bg-page);
        padding: .55rem .75rem; text-transform: uppercase;
    }
    tbody td { padding: .6rem .75rem; color: #374151; border-bottom: 1px solid var(--bg-page); }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover td { background: #f7faff; }

    .badge { display: inline-block; background: var(--pill-bg); color: var(--pill-text); font-size: .72rem; font-weight: 600; padding: 2px 8px; border-radius: 99px; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="stats-grid">
        <div class="stat-card indigo">
            <span class="stat-icon">👥</span>
            <div>
                <div class="stat-num"><?php echo e($stats['total_candidats']); ?></div>
                <div class="stat-label">Candidats dans la base</div>
            </div>
        </div>
        <div class="stat-card violet">
            <span class="stat-icon">📋</span>
            <div>
                <div class="stat-num"><?php echo e($stats['total_offres']); ?></div>
                <div class="stat-label">Offres d'emploi</div>
            </div>
        </div>
        <div class="stat-card cyan">
            <span class="stat-icon">🏢</span>
            <div>
                <div class="stat-num"><?php echo e($stats['total_employeurs']); ?></div>
                <div class="stat-label">Entreprises inscrites</div>
            </div>
        </div>
        <div class="stat-card emerald">
            <span class="stat-icon">🎯</span>
            <div>
                <div class="stat-num"><?php echo e($stats['total_matchings']); ?></div>
                <div class="stat-label">Matchings effectués</div>
            </div>
        </div>
    </div>

       
    <?php $offresEnAttente = \App\Models\Offre::where('statut_admin', 'en_attente')->count(); ?>
    <?php if($offresEnAttente > 0): ?>
    <div class="alert-offres">
        <div>
            <h3>⏳ Offres en attente de validation</h3>
            <p>
                <strong><?php echo e($offresEnAttente); ?></strong>
                offre(s) déposée(s) par les employeurs nécessitent votre approbation.
            </p>
        </div>
        <a href="<?php echo e(route('admin.offres.validation')); ?>" class="btn btn-warning">
            📋 Valider les offres
        </a>
    </div>
    <?php endif; ?>



    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-bottom:1.5rem">







    

        
        <div class="card">
            <h3>📊 Statut des candidatures</h3>

            <?php
                $total   = max($stats['total_matchings'], 1);
                $pctAcc  = round($stats['acceptes']   / $total * 100);
                $pctRef  = round($stats['refuses']    / $total * 100);
                $pctAtt  = round($stats['en_attente'] / $total * 100);
            ?>

            <div style="margin-bottom:1rem">
                <div style="display:flex;justify-content:space-between;margin-bottom:.35rem">
                    <span style="font-size:.82rem;color:#059669">✓ Acceptés</span>
                    <span style="font-size:.82rem;font-weight:700;color:#059669"><?php echo e($stats['acceptes']); ?></span>
                </div>
                <div class="progress">
                    <div class="progress-fill" style="width:<?php echo e($pctAcc); ?>%;background:#1d56a5"></div>
                </div>
            </div>

            <div style="margin-bottom:1rem">
                <div style="display:flex;justify-content:space-between;margin-bottom:.35rem">
                    <span style="font-size:.82rem;color:#e8720c">⏳ En attente</span>
                    <span style="font-size:.82rem;font-weight:700;color:#e8720c"><?php echo e($stats['en_attente']); ?></span>
                </div>
                <div class="progress">
                    <div class="progress-fill" style="width:<?php echo e($pctAtt); ?>%;background:#e8720c"></div>
                </div>
            </div>

            <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:.35rem">
                    <span style="font-size:.82rem;color:#dc2626">✗ Refusés</span>
                    <span style="font-size:.82rem;font-weight:700;color:#dc2626"><?php echo e($stats['refuses']); ?></span>
                </div>
                <div class="progress">
                    <div class="progress-fill" style="width:<?php echo e($pctRef); ?>%;background:#dc2626"></div>
                </div>
            </div>

            <div style="margin-top:1.25rem;padding-top:1rem;border-top:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
                <span style="font-size:.82rem;color:var(--text-muted)">Score CV moyen</span>
                <span style="font-size:1.5rem;font-weight:800;color:var(--blue-dark)">
                    <?php echo e($stats['score_moyen']); ?><span style="font-size:.9rem;font-weight:400;color:#aaa">/100</span>
                </span>
            </div>
        </div>

        










    
    <div class="card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem">
            <h3 style="margin:0">📋 Offres récentes</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Poste</th>
                        <th>Entreprise</th>
                        <th>Ville</th>
                        <th>Expérience</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $offresRecentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td style="font-weight:600;color:var(--text-main)"><?php echo e($offre->Titre_Poste); ?></td>
                        <td><span class="badge"><?php echo e($offre->employeur->Entreprise ?? '—'); ?></span></td>
                        <td>📍 <?php echo e($offre->Ville); ?></td>
                        <td><?php echo e($offre->Experience_Min); ?> an(s)+</td>
                        <td>
                            <a href="<?php echo e(route('admin.matching.resultats', $offre->ID)); ?>"
   class="btn btn-primary btn-sm">
    🎯 Matcher
</a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>