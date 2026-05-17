
<?php $__env->startSection('title', 'Mes Offres'); ?>
<?php $__env->startSection('content'); ?>
    <div class="page-header">
        <div>
            <h2>Mes Offres d'Emploi</h2>
            <p><?php echo e($offres->count()); ?> offre(s) publiee(s)</p>
        </div>
        <a href="<?php echo e(route('employeur.offres.create')); ?>" class="btn btn-primary">+ Nouvelle offre</a>
    </div>
    <?php if($offres->isEmpty()): ?>
        <div class="card"><div class="empty"><div class="ico">📭</div><h3>Aucune offre</h3></div></div>
    <?php else: ?>
        <?php $__currentLoopData = $offres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="card" style="margin-bottom:1.25rem;padding:1.5rem">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:2rem">
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem">
                        <h3 style="font-size:1.25rem;font-weight:700;color:#111827"><?php echo e($offre->Titre_Poste); ?></h3>
                        <span class="badge badge-green">Active</span>
                    </div>
                    <div class="offre-meta" style="margin-bottom:.75rem">
                        <span>📍 <?php echo e($offre->Ville); ?></span>
                        <span>💼 <?php if($offre->Experience_Min == 0): ?> Debutant <?php else: ?> <?php echo e($offre->Experience_Min); ?> an(s) <?php endif; ?></span>
                        <?php if($offre->Salaire_Estime): ?><span>💰 <?php echo e(number_format($offre->Salaire_Estime, 0, ',', ' ')); ?> DT/mois</span><?php endif; ?>
                    </div>
                    <div class="tags-box">
                        <?php $__currentLoopData = $offre->competences_array; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span class="tag"><?php echo e($comp); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem;min-width:170px;flex-shrink:0">
                    <?php $nb = \App\Models\Candidature::where('offre_id', $offre->ID)->where('statut', 'valide_admin')->count(); ?>
                    <a href="<?php echo e(route('employeur.candidats.index')); ?>?offre_id=<?php echo e($offre->ID); ?>" class="btn btn-blue btn-sm" style="justify-content:center">👥 Voir candidats</a>
                    <a href="<?php echo e(route('employeur.offres.edit', $offre->ID)); ?>" class="btn btn-secondary btn-sm" style="justify-content:center">✏️ Modifier</a>
                    <form method="POST" action="<?php echo e(route('employeur.offres.archiver', $offre->ID)); ?>" onsubmit="return confirm('Archiver?')" style="margin:0">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn btn-sm" style="width:100%;background:#fff7ed;color:#c2410c;border:1px solid #fed7aa">📦 Archiver</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('employeur.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/employeur/offres/index.blade.php ENDPATH**/ ?>