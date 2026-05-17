```php

<?php $__env->startSection('title', 'Notifications'); ?>

<?php $__env->startSection('content'); ?>

<div style="max-width:900px;margin:0 auto;padding:2rem 1.5rem">

    <h2 style="font-size:1.75rem;font-weight:800;color:#111827;margin-bottom:1.75rem">
        Notifications
    </h2>

    
    <div style="background:#f5f3ff;border-left:4px solid #6366f1;border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1rem;box-shadow:0 1px 4px rgba(0,0,0,.06)">
        <div style="display:flex;justify-content:space-between;margin-bottom:.4rem">
            <span style="font-weight:700;color:#1f2937">👋 Bienvenue <?php echo e(Auth::guard('candidat')->user()->Prenom); ?> !</span>
            <span style="font-size:.8rem;color:#9ca3af">Aujourd'hui</span>
        </div>
        <p style="color:#4b5563;font-size:.9rem">Votre compte a été créé avec succès. Complétez votre profil pour maximiser vos chances !</p>
    </div>

    
    <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="background:<?php echo e($notif->lu ? '#fff' : '#fefce8'); ?>;border-left:4px solid <?php echo e($notif->lu ? '#e5e7eb' : '#f59e0b'); ?>;border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1rem;box-shadow:0 1px 4px rgba(0,0,0,.06)">
            <div style="display:flex;justify-content:space-between;margin-bottom:.4rem">
                <span style="font-weight:700;color:#1f2937"><?php echo e($notif->lu ? '🔔' : '🔴'); ?> Notification</span>
                <span style="font-size:.8rem;color:#9ca3af"><?php echo e(\Carbon\Carbon::parse($notif->created_at)->format('d/m/Y')); ?></span>
            </div>
            <p style="color:#4b5563;font-size:.9rem"><?php echo e($notif->message); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('candidat.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/candidat/notifications/index.blade.php ENDPATH**/ ?>