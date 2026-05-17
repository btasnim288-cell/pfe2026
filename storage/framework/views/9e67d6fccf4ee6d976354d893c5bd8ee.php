

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-1">Validation des offres</h2>
    <p class="text-muted mb-4">Offres en attente de validation</p>

    <?php $__empty_1 = true; $__currentLoopData = $offresEnAttente; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">
                    <?php echo e($offre->Titre_Poste); ?>

                    <span class="badge bg-warning text-dark">⏳ En attente</span>
                </h5>
                <p class="mb-1">🏢 <strong>Entreprise :</strong> <?php echo e($offre->employeur->Entreprise ?? '—'); ?></p>
                <p class="mb-1">📍 <strong>Ville :</strong> <?php echo e($offre->Ville); ?></p>
                <p class="mb-1">💼 <strong>Expérience min :</strong> <?php echo e($offre->Experience_Min); ?> ans</p>
                <p class="mb-1">💰 <strong>Salaire :</strong> <?php echo e($offre->Salaire_Estime); ?> DT</p>
                <p class="mb-3">🔧 <strong>Compétences :</strong> <?php echo e($offre->Competences_Requises); ?></p>

                <div style="display:flex;flex-direction:column;align-items:stretch;gap:.5rem;flex-shrink:0;min-width:130px">
                    <form action="<?php echo e(route('admin.offres.approuver', $offre->ID)); ?>" method="POST" style="margin:0">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="statut_admin" value="approuvee">
                        <button type="submit" style="width:100%;background:#059669;color:#fff;border:none;border-radius:7px;padding:.45rem 1rem;font-size:.8rem;font-weight:600;cursor:pointer">
                            ✅ Approuver
                        </button>
                    </form>
                    <form action="<?php echo e(route('admin.offres.rejeter', $offre->ID)); ?>" method="POST" style="margin:0">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="statut_admin" value="rejetee">
                        <button type="submit" style="width:100%;background:#fee2e2;color:#991b1b;border:none;border-radius:7px;padding:.45rem 1rem;font-size:.8rem;font-weight:600;cursor:pointer">
                            ❌ Rejeter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="alert alert-info">
            Aucune offre en attente de validation.
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/admin/offres/validation.blade.php ENDPATH**/ ?>