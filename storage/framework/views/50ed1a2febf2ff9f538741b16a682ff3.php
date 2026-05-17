

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>

    
    <div class="page-header">
        <div>
            <h2>👋 Bienvenue, <?php echo e($employeur->Entreprise); ?></h2>
            <p>Dashboard Entreprise · <?php echo e($employeur->Ville); ?> · <?php echo e($employeur->Secteur); ?></p>
        </div>
    </div>

    
    <?php if(isset($notifications) && $notifications->count() > 0): ?>
    <div style="background:#fff3cd;border:2px solid #e8720c;border-radius:.75rem;padding:1.25rem;margin-bottom:1.5rem">
        <h4 style="color:#92400e;margin-bottom:.75rem;font-size:1rem">
            🔔 <?php echo e($notifications->count()); ?> nouvelle(s) notification(s)
        </h4>
        <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid #fcd34d">
            <div>
                <span style="color:#92400e;font-size:.9rem"><?php echo e($notif->message); ?></span>
                <span style="color:#b45309;font-size:.75rem;margin-left:.5rem">
                    · <?php echo e($notif->created_at->diffForHumans()); ?>

                </span>
            </div>
            <a href="<?php echo e(route('employeur.candidats.index')); ?>?offre_id=<?php echo e($notif->offre_id); ?>"
               class="btn btn-primary btn-sm" style="margin-left:1rem">
                Voir les candidats →
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <form method="POST" action="<?php echo e(route('employeur.notifications.lire')); ?>" style="margin-top:.75rem">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:none;border:none;color:#b45309;font-size:.8rem;cursor:pointer;text-decoration:underline">
                ✓ Tout marquer comme lu
            </button>
        </form>
    </div>
    <?php endif; ?>

    
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-num"><?php echo e($stats['offres_actives']); ?></div>
            <div class="stat-label">📢 Offres actives</div>
        </div>
        <div class="stat-card blue-mid">
            <div class="stat-num"><?php echo e($stats['candidats_matches']); ?></div>
            <div class="stat-label">🤝 Candidats matchés</div>
        </div>
        <div class="stat-card blue-light">
            <div class="stat-num"><?php echo e($stats['en_attente']); ?></div>
            <div class="stat-label">⏳ En attente</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-num"><?php echo e($stats['acceptes']); ?></div>
            <div class="stat-label">✅ Acceptés</div>
        </div>
    </div>

    
    <div class="card">
        <div class="quick-grid">
            <a href="<?php echo e(route('employeur.offres.create')); ?>" class="quick-card">
                <div class="quick-icon indigo">✏️</div>
                <h4>Créer une offre d'emploi</h4>
                <p>Publiez une nouvelle offre en quelques minutes</p>
            </a>
            <a href="<?php echo e(route('employeur.offres.index')); ?>" class="quick-card">
                <div class="quick-icon blue">📋</div>
                <h4>Voir mes offres</h4>
                <p>Gérez toutes vos offres publiées</p>
            </a>
            <a href="<?php echo e(route('employeur.candidats.index')); ?>" class="quick-card">
                <div class="quick-icon sky">👥</div>
                <h4>Voir les candidats</h4>
                <p>Consultez tous les profils disponibles</p>
            </a>
        </div>
    </div>

    
    <div class="card">
        <div class="flex items-center justify-between" style="margin-bottom:1rem">
            <h3 style="margin-bottom:0">📌 Offres récentes</h3>
            <a href="<?php echo e(route('employeur.offres.index')); ?>" class="lnk text-sm">Voir toutes →</a>
        </div>

        <?php if($offresRecentes->isEmpty()): ?>
            <div class="empty">
                <div class="ico">📭</div>
                <h3>Aucune offre publiée</h3>
                <p><a href="<?php echo e(route('employeur.offres.create')); ?>" class="lnk">Créez votre première offre →</a></p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Poste</th>
                            <th>Ville</th>
                            <th>Expérience min.</th>
                            <th>Salaire estimé</th>
                            <th>Candidats</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $offresRecentes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td style="font-weight:600"><?php echo e($offre->Titre_Poste); ?></td>
                            <td>📍 <?php echo e($offre->Ville); ?></td>
                            <td>
                                <?php if($offre->Experience_Min == 0): ?>
                                    Débutant accepté
                                <?php else: ?>
                                    <?php echo e($offre->Experience_Min); ?> an(s)+
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($offre->Salaire_Estime): ?>
                                    <?php echo e(number_format($offre->Salaire_Estime, 0, ',', ' ')); ?> DT/mois
                                <?php else: ?>
                                    <span class="text-gray">—</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php $nb = \App\Models\Candidature::where('offre_id', $offre->ID)->count(); ?>
                                <?php if($nb > 0): ?>
                                    <span class="badge badge-blue"><?php echo e($nb); ?> candidat(s)</span>
                                <?php else: ?>
                                    <span class="text-gray text-sm">Aucun</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="<?php echo e(route('employeur.offres.edit', $offre->ID)); ?>"
                                       class="btn btn-secondary btn-sm">✏️</a>
                                    <a href="<?php echo e(route('employeur.candidats.index')); ?>?offre_id=<?php echo e($offre->ID); ?>"
                                       class="btn btn-primary btn-sm">👥</a>
                                    
                                    <form method="POST"
                                          action="<?php echo e(route('employeur.offres.archiver', $offre->ID)); ?>"
                                          onsubmit="return confirm('Archiver cette offre ?')">
                                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                        <button class="btn btn-sm"
                                                style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa">
                                            📦
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('employeur.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/employeur/dashboard/index.blade.php ENDPATH**/ ?>