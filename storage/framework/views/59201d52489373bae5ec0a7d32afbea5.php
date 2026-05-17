
<?php $__env->startSection('title', 'Mon espace candidat'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #f0f4f8; }

    .header { background: white; box-shadow: 0 2px 8px rgba(29,86,165,.08); padding: 0 48px; height: 60px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #c5d8f0; }
    .logo { font-size: 1.3rem; font-weight: 800; color: #1a3a6b; text-decoration: none; }

    .main-content { display: flex; min-height: calc(100vh - 60px); }
    .sidebar { width: 256px; background: white; border-right: 1px solid #c5d8f0; box-shadow: 4px 0 20px rgba(29,86,165,.08); padding: 1.5rem 0; flex-shrink: 0; display: flex; flex-direction: column; }
    .sidebar-inner { flex: 1; padding: 0 1rem; }
    .menu-item { padding: .7rem .9rem; cursor: pointer; transition: all .2s; display: flex; align-items: center; gap: .65rem; color: #374151; font-weight: 500; font-size: .88rem; border-radius: .5rem; margin-bottom: .2rem; border: none; background: none; width: 100%; text-align: left; text-decoration: none; }
    .menu-item:hover { background: #dbeafe; color: #1a3a6b; transform: translateX(4px); }
    .menu-item.active { background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: #fff; box-shadow: 0 4px 12px rgba(29,86,165,.35); }

    .sidebar-footer { padding: 1rem; border-top: 1px solid #c5d8f0; margin-top: auto; }
    .admin-info { display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem; }
    .admin-avatar { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #1d56a5, #1a3a6b); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .85rem; color: #fff; flex-shrink: 0; }
    .admin-name { font-size: .85rem; font-weight: 600; color: #1a3a6b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .btn-logout-side { width: 100%; padding: .35rem .8rem; background: #e8eef6; color: #374151; border: none; border-radius: .5rem; font-size: .8rem; font-weight: 600; cursor: pointer; font-family: inherit; transition: background .2s; }
    .btn-logout-side:hover { background: #d0ddf0; }

    .content-area { flex: 1; padding: 2.5rem; overflow-y: auto; }
    .page-section { display: none; }
    .page-section.active { display: block; }
    .section-title { font-size: 1.875rem; font-weight: 800; color: #1a3a6b; margin-bottom: 2rem; }

    .indicators-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem; margin-bottom: 2.5rem; }
    .indicator-card { background: white; border-radius: 16px; padding: 1.75rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); border: 1px solid #c5d8f0; transition: transform .3s; }
    .indicator-card:hover { transform: translateY(-6px); }
    .indicator-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
    .indicator-title { font-size: .85rem; color: #6b7280; }
    .indicator-icon { width: 42px; height: 42px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; }
    .indicator-value { font-size: 2.5rem; font-weight: 800; color: #1a3a6b; margin-bottom: .5rem; }
    .indicator-label { font-size: .8rem; color: #9ca3af; }

    .profile-card { background: white; border-radius: 16px; padding: 2.25rem; box-shadow: 0 4px 16px rgba(29,86,165,.08); margin-bottom: 1.5rem; border: 1px solid #c5d8f0; }
    .profile-avatar-large { width: 100px; height: 100px; border-radius: 50%; background: linear-gradient(135deg, #1d56a5, #1a3a6b); display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem; font-weight: 800; }
    .profile-tag { padding: 4px 12px; background: #dbeafe; border-radius: 20px; font-size: .75rem; font-weight: 600; color: #1a3a6b; display: inline-block; margin: 3px; }
    .section-subtitle { font-size: 1.1rem; font-weight: 700; color: #1a3a6b; margin-bottom: 1.25rem; padding-bottom: .75rem; border-bottom: 2px solid #dbeafe; }
    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label { display: block; margin-bottom: .5rem; color: #374151; font-weight: 600; font-size: .875rem; }
    .form-group input, .form-group select, .form-group textarea { width: 100%; padding: .75rem 1rem; border: 1.5px solid #c5d8f0; border-radius: 10px; font-size: .875rem; background: #f7faff; font-family: inherit; color: #1f2937; }
    .btn-primary { padding: .875rem 1.75rem; background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: white; border: none; border-radius: 10px; font-size: .9rem; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; }

    .empty-state { text-align: center; padding: 3rem; color: #9ca3af; }
    .notification-item { background: white; border-left: 4px solid #1d56a5; border-radius: 10px; padding: 1.375rem; margin-bottom: .875rem; box-shadow: 0 2px 10px rgba(29,86,165,.08); }
    .notification-unread { background: #f0f6ff; }
    .notification-header { display: flex; justify-content: space-between; margin-bottom: .625rem; }
    .notification-title { font-weight: 700; color: #1a3a6b; }
    .notification-time { font-size: .75rem; color: #9ca3af; }
    .notification-body { color: #6b7280; font-size: .875rem; line-height: 1.6; }

    .upload-zone { border: 3px dashed #c5d8f0; border-radius: 16px; padding: 2.5rem; text-align: center; cursor: pointer; background: #f7faff; margin-top: 1.25rem; }
    .upload-zone:hover { border-color: #1d56a5; background: #eef4fb; }

    .offers-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(340px,1fr)); gap: 1.25rem; }
    .offer-card { background: white; border-radius: 16px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(29,86,165,.07); transition: all .3s; border: 1px solid #c5d8f0; }
    .offer-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(29,86,165,.15); border-color: #1d56a5; }
    .offer-title { font-size: 1.05rem; font-weight: 800; color: #1a3a6b; margin-bottom: 4px; }
    .offer-company { color: #1d56a5; font-weight: 700; font-size: .875rem; margin-bottom: .875rem; }
    .offer-tags { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 1rem; }
    .offer-tag { padding: 5px 12px; background: #f0f4f8; border-radius: 20px; font-size: .75rem; font-weight: 600; color: #374151; border: 1px solid #c5d8f0; }
    .offer-actions { display: flex; gap: .625rem; margin-top: 1rem; }
    .btn-details { flex: 1; padding: 11px; border: 2px solid #1d56a5; background: white; color: #1d56a5; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: .875rem; transition: all .3s; }
    .btn-details:hover { background: #1d56a5; color: white; }
    .btn-postuler { flex: 1; padding: 11px; background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: white; border: none; border-radius: 10px; cursor: pointer; font-weight: 700; font-size: .875rem; }

    .filters-box { background: white; border-radius: 16px; padding: 1.5rem; margin-bottom: 1.75rem; box-shadow: 0 2px 12px rgba(29,86,165,.07); border: 1px solid #c5d8f0; }
    .filters-title { font-size: .9rem; font-weight: 700; color: #1a3a6b; margin-bottom: 1rem; }
    .filter-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: .75rem; align-items: start; }
    .filter-select { width: 100%; padding: .625rem .875rem; border: 1.5px solid #c5d8f0; border-radius: 10px; font-size: .8rem; background: #f7faff; cursor: pointer; font-weight: 500; color: #374151; height: 42px; }
    .filter-select:focus { outline: none; border-color: #1d56a5; }
    .comp-wrapper { position: relative; }
    .comp-btn { width: 100%; padding: .625rem .875rem; border: 1.5px solid #c5d8f0; border-radius: 10px; font-size: .8rem; background: #f7faff; cursor: pointer; font-weight: 500; color: #374151; display: flex; justify-content: space-between; align-items: center; height: 42px; transition: all .2s; }
    .comp-btn:hover { border-color: #1d56a5; }
    .comp-menu { display: none; position: absolute; top: 48px; left: 0; width: 380px; background: white; border: 1.5px solid #c5d8f0; border-radius: 12px; box-shadow: 0 8px 30px rgba(29,86,165,.15); z-index: 9999; padding: 16px; max-height: 420px; overflow-y: auto; }
    .comp-group-label { font-size: .7rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .5px; margin: 12px 0 6px; }
    .comp-group-label:first-child { margin-top: 0; }
    .comp-tags-row { display: flex; flex-wrap: wrap; gap: 6px; }
    .comp-tag { padding: 5px 12px; background: #f0f4f8; border: 1.5px solid #c5d8f0; border-radius: 20px; font-size: .75rem; font-weight: 600; color: #374151; cursor: pointer; transition: all .15s; user-select: none; display: inline-block; margin-bottom: 4px; }
    .comp-tag:hover { border-color: #1d56a5; color: #1a3a6b; background: #dbeafe; }
    .comp-tag.selected { background: #1d56a5 !important; color: white !important; border-color: #1d56a5 !important; }
    .comp-footer { margin-top: 14px; padding-top: 12px; border-top: 1px solid #e8eef6; display: flex; justify-content: space-between; align-items: center; }

    .modal-overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,.55); z-index: 9999; justify-content: center; align-items: center; padding: 20px; backdrop-filter: blur(3px); }
    .modal-box { background: white; border-radius: 16px; width: 100%; max-width: 660px; max-height: 90vh; overflow-y: auto; position: relative; box-shadow: 0 25px 60px rgba(0,0,0,.3); }
    .modal-header { padding: 1.5rem 2rem 1rem; border-bottom: 1px solid #e8eef6; }
    .modal-header h2 { font-size: 1.25rem; font-weight: 800; color: #1a3a6b; margin-bottom: 4px; }
    .modal-header p { color: #1d56a5; font-weight: 600; font-size: .8rem; }
    .modal-body { padding: 1.5rem 2rem; }
    .modal-footer { padding: 1rem 2rem; border-top: 1px solid #e8eef6; display: flex; gap: .75rem; background: white; border-radius: 0 0 16px 16px; }
    .modal-close { position: absolute; top: 14px; right: 14px; background: #f0f4f8; border: none; width: 32px; height: 32px; border-radius: 50%; cursor: pointer; font-size: .9rem; display: flex; align-items: center; justify-content: center; transition: all .2s; }
    .modal-close:hover { background: #c5d8f0; transform: rotate(90deg); }
    .detail-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 1.25rem; }
    .detail-tag { padding: 6px 16px; background: #dbeafe; color: #1a3a6b; border-radius: 20px; font-size: .8rem; font-weight: 600; }
    .modal-section-label { font-size: .9rem; font-weight: 700; color: #1a3a6b; margin: 1.25rem 0 .75rem; padding-bottom: .5rem; border-bottom: 1px solid #e8eef6; }
    .comp-tag-modal { padding: 5px 14px; background: #dbeafe; border: 1px solid #c5d8f0; border-radius: 20px; font-size: .75rem; font-weight: 600; color: #1a3a6b; display: inline-block; margin: 3px; }
    .mission-item { display: flex; align-items: flex-start; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f9fafb; color: #374151; font-size: .875rem; line-height: 1.5; }
    .check-icon { color: #1d56a5; font-weight: 700; flex-shrink: 0; }
    .btn-postuler-main { flex: 1; padding: .875rem; background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: white; border: none; border-radius: 10px; font-size: .9rem; font-weight: 700; cursor: pointer; }
    .btn-fermer { padding: .875rem 1.75rem; background: white; border: 1.5px solid #c5d8f0; color: #6b7280; border-radius: 10px; font-size: .875rem; font-weight: 600; cursor: pointer; }
    .required-star { color: #ef4444; }
    .form-group-post { margin-bottom: 1rem; }
    .form-group-post label { display: block; margin-bottom: .375rem; color: #374151; font-weight: 600; font-size: .8rem; }
    .form-group-post input, .form-group-post select, .form-group-post textarea { width: 100%; padding: .7rem .875rem; border: 1.5px solid #c5d8f0; border-radius: 10px; font-size: .875rem; background: #f7faff; font-family: inherit; }
    .form-group-post input[readonly] { background: #f0f4f8; color: #6b7280; }
    .btn-envoyer { flex: 1; padding: .875rem; background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: white; border: none; border-radius: 10px; font-size: .9rem; font-weight: 700; cursor: pointer; }

    .page-btn { display: inline-flex; align-items: center; justify-content: center; min-width: 36px; height: 36px; padding: 0 .75rem; border-radius: 8px; border: 1.5px solid #c5d8f0; background: #fff; color: #374151; font-size: .82rem; font-weight: 600; text-decoration: none; transition: all .2s; }
    .page-btn:hover { background: #dbeafe; color: #1a3a6b; border-color: #1d56a5; }
    .page-btn.active { background: #1a3a6b; color: #fff; border-color: #1a3a6b; }
    .page-btn.disabled { color: #c0c0c0; border-color: #e2e8f0; pointer-events: none; }

    @media (max-width: 768px) { .sidebar { display: none; } .indicators-grid { grid-template-columns: 1fr 1fr; } .content-area { padding: 1.25rem; } .form-row { grid-template-columns: 1fr; } .offers-grid { grid-template-columns: 1fr; } .filter-grid { grid-template-columns: 1fr 1fr; } }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div>
    <div class="header">
        <span class="logo">🎯 CV Match</span>
    </div>

    <div class="main-content">
        <div class="sidebar">
            <div class="sidebar-inner">
                <div class="menu-item active" onclick="showSection('dashboardSection', this)"><span>📊</span><span>Dashboard</span></div>
                <div class="menu-item" onclick="showSection('profileSection', this)"><span>👤</span><span>Mon Profil</span></div>
                <div class="menu-item" onclick="showSection('offresSection', this)"><span>💼</span><span>Offres disponibles</span></div>
                <div class="menu-item" onclick="showSection('candidaturesSection', this)"><span>📝</span><span>Mes candidatures</span></div>
                <div class="menu-item" onclick="showSection('notificationsSection', this)"><span>🔔</span><span>Notifications</span></div>
            </div>
            <div class="sidebar-footer">
                <div class="admin-info">
                    <div class="admin-avatar"><?php echo e(substr($candidat->Prenom,0,1)); ?><?php echo e(substr($candidat->Nom,0,1)); ?></div>
                    <div class="admin-name"><?php echo e($candidat->Prenom); ?> <?php echo e($candidat->Nom); ?></div>
                </div>
                <form method="POST" action="<?php echo e(route('candidat.logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="btn-logout-side">🚪 Déconnexion</button>
                </form>
            </div>
        </div>

        <div class="content-area">
            <?php if(session('success')): ?>
            <div style="background:#dbeafe;color:#1a3a6b;padding:1rem 1.5rem;border-radius:10px;margin-bottom:1.5rem;font-weight:600;border-left:4px solid #1d56a5;">✅ <?php echo e(session('success')); ?></div>
            <?php endif; ?>

            
            <div id="dashboardSection" class="page-section active">
                <h1 class="section-title">Tableau de bord</h1>
                <div class="indicators-grid">
                    <div class="indicator-card">
                        <div class="indicator-header"><div class="indicator-title">Offres disponibles</div><div class="indicator-icon" style="background:#dbeafe;">💼</div></div>
                        <div class="indicator-value"><?php echo e($totalOffres); ?></div>
                        <div class="indicator-label">Nouvelles opportunités</div>
                    </div>
                    <div class="indicator-card">
                        <div class="indicator-header"><div class="indicator-title">Candidatures envoyées</div><div class="indicator-icon" style="background:#fef3c7;">📨</div></div>
                        <div class="indicator-value"><?php echo e($candidatures->count()); ?></div>
                        <div class="indicator-label">Total candidatures</div>
                    </div>
                    <div class="indicator-card">
                        <div class="indicator-header"><div class="indicator-title">En attente</div><div class="indicator-icon" style="background:#f3f4f6;">⏳</div></div>
                        <div class="indicator-value"><?php echo e($candidatures->where('statut','en_attente')->count()); ?></div>
                        <div class="indicator-label">En cours d'évaluation</div>
                    </div>
                    <div class="indicator-card">
                        <div class="indicator-header"><div class="indicator-title">Acceptées</div><div class="indicator-icon" style="background:#dcfce7;">✓</div></div>
                        <div class="indicator-value"><?php echo e($candidatures->where('statut','accepte')->count()); ?></div>
                        <div class="indicator-label">Réponses positives</div>
                    </div>
                </div>
                <div style="background:white;border-radius:16px;padding:2rem;box-shadow:0 4px 16px rgba(29,86,165,.08);border:1px solid #c5d8f0;">
                    <?php if($candidatures->count() > 0): ?>
                        <p style="font-size:.9rem;font-weight:600;color:#1a3a6b;margin-bottom:1rem;">Dernières candidatures :</p>
                        <?php $__currentLoopData = $candidatures->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:.75rem 0;border-bottom:1px solid #f0f4f8;">
                            <span style="font-weight:600;color:#1a3a6b;"><?php echo e($c->offre->Titre_Poste ?? '-'); ?></span>
                            <?php if($c->statut == 'accepte'): ?>
                                <span style="padding:4px 12px;background:#dcfce7;color:#16a34a;border-radius:20px;font-size:.75rem;font-weight:700;">✓ Acceptée</span>
                            <?php elseif($c->statut == 'refuse'): ?>
                                <span style="padding:4px 12px;background:#fee2e2;color:#dc2626;border-radius:20px;font-size:.75rem;font-weight:700;">✕ Refusée</span>
                            <?php else: ?>
                                <span style="padding:4px 12px;background:#fef3c7;color:#d97706;border-radius:20px;font-size:.75rem;font-weight:700;">⏳ En attente</span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                    <div class="empty-state">
                        <div style="font-size:3rem;margin-bottom:1rem;">📭</div>
                        <p>Vous n'avez pas encore envoyé de candidature.</p>
                        <p style="margin-top:.5rem;color:#1d56a5;font-weight:600;cursor:pointer;" onclick="showSection('offresSection', document.querySelectorAll('.menu-item')[2])">Explorez les offres disponibles →</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div id="profileSection" class="page-section">
                <h1 class="section-title">Mon Profil</h1>
                <div class="profile-card">
                    <div style="display:flex;align-items:center;gap:1.5rem;margin-bottom:1.875rem;">
                        <div class="profile-avatar-large"><?php echo e(substr($candidat->Prenom,0,1)); ?><?php echo e(substr($candidat->Nom,0,1)); ?></div>
                        <div>
                            <h2 style="font-size:1.375rem;color:#1a3a6b;margin-bottom:5px;"><?php echo e($candidat->Prenom); ?> <?php echo e($candidat->Nom); ?></h2>
                            <p style="color:#6b7280;"><?php echo e($candidat->Email); ?></p>
                            <div style="margin-top:.625rem;">
                                <?php if($candidat->contrat): ?><span class="profile-tag"><?php echo e($candidat->contrat); ?></span><?php endif; ?>
                                <?php if($candidat->Ville): ?><span class="profile-tag"><?php echo e($candidat->Ville); ?></span><?php endif; ?>
                                <?php if($candidat->remote): ?><span class="profile-tag"><?php echo e($candidat->remote); ?></span><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="section-subtitle">Informations personnelles</div>
                    <div class="form-row">
                        <div class="form-group"><label>Prénom</label><input type="text" value="<?php echo e($candidat->Prenom); ?>" readonly></div>
                        <div class="form-group"><label>Nom</label><input type="text" value="<?php echo e($candidat->Nom); ?>" readonly></div>
                    </div>
                    <div class="form-row">
                        <div class="form-group"><label>Email</label><input type="text" value="<?php echo e($candidat->Email); ?>" readonly></div>
                        <div class="form-group"><label>Téléphone</label><input type="text" value="<?php echo e($candidat->Telephone ?? 'Non renseigné'); ?>" readonly></div>
                    </div>
                </div>
                <div class="profile-card">
                    <div class="section-subtitle">Profil professionnel</div>
                    <div class="form-row">
                        <div class="form-group"><label>Niveau d'étude</label><input type="text" value="<?php echo e($candidat->Niveau_Etude ?? 'Non renseigné'); ?>" readonly></div>
                        <div class="form-group"><label>Expérience</label><input type="text" value="<?php echo e(($candidat->Experience_Annees ?? '0') . ' ans'); ?>" readonly></div>
                    </div>
                    <div class="form-group"><label>Compétences</label><input type="text" value="<?php echo e($candidat->Competences ?? 'Non renseigné'); ?>" readonly></div>
                    <div class="form-row">
                        <div class="form-group"><label>Contrat recherché</label><input type="text" value="<?php echo e($candidat->contrat ?? 'Non renseigné'); ?>" readonly></div>
                        <div class="form-group"><label>Télétravail</label><input type="text" value="<?php echo e($candidat->remote ?? 'Non renseigné'); ?>" readonly></div>
                    </div>
                    <a href="<?php echo e(route('candidat.formulaire')); ?>" class="btn-primary" style="margin-top:.625rem;">✏️ Modifier mon profil</a>
                </div>
                <div class="profile-card">
                    <div class="section-subtitle">Mon CV</div>
                    <?php if($candidat->cv_path): ?>
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:1.25rem;background:white;border:1px solid #c5d8f0;border-radius:16px;box-shadow:0 2px 8px rgba(29,86,165,.06);">
                            <div style="display:flex;align-items:center;gap:.875rem;">
                                <div style="width:48px;height:48px;background:#dbeafe;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:1.5rem;">📄</div>
                                <div>
                                    <div style="font-weight:700;color:#1a3a6b;font-size:.9rem;"><?php echo e($candidat->cv_nom); ?></div>
                                    <div style="font-size:.75rem;color:#9ca3af;margin-top:3px;">Téléchargé le <?php echo e(\Carbon\Carbon::parse($candidat->updated_at)->format('d/m/Y')); ?></div>
                                </div>
                            </div>
                            <div style="display:flex;gap:.625rem;flex-wrap:wrap;">
                                <a href="<?php echo e(route('candidat.cv.voir')); ?>" target="_blank" style="padding:9px 18px;background:#dbeafe;color:#1a3a6b;border-radius:10px;text-decoration:none;font-weight:600;font-size:.8rem;">👁 Consulter</a>
                                <form action="<?php echo e(route('candidat.cv.upload')); ?>" method="POST" enctype="multipart/form-data" id="cvFormChange">
                                    <?php echo csrf_field(); ?>
                                    <input type="file" id="cvInputChange" name="cv" accept=".pdf,.doc,.docx" style="display:none;" onchange="document.getElementById('cvFormChange').submit()">
                                    <button type="button" onclick="document.getElementById('cvInputChange').click()" style="padding:9px 18px;background:#fef9c3;color:#b45309;border:none;border-radius:10px;font-weight:600;font-size:.8rem;cursor:pointer;">✏️ Modifier</button>
                                </form>
                                <a href="<?php echo e(route('candidat.cv.telecharger')); ?>" style="padding:9px 18px;background:#dcfce7;color:#16a34a;border-radius:10px;text-decoration:none;font-weight:600;font-size:.8rem;">⬇️ Télécharger</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><div style="font-size:3rem;opacity:.4;margin-bottom:1rem;">📄</div><p>Aucun CV enregistré.</p></div>
                        <form action="<?php echo e(route('candidat.cv.upload')); ?>" method="POST" enctype="multipart/form-data" id="cvForm">
                            <?php echo csrf_field(); ?>
                            <div class="upload-zone" onclick="document.getElementById('cvInput').click()">
                                <span style="font-size:2.5rem;">📤</span>
                                <p style="color:#1d56a5;font-weight:600;margin-top:.625rem;">Cliquez pour télécharger votre CV</p>
                                <p style="font-size:.75rem;color:#9ca3af;margin-top:.375rem;">PDF, DOC, DOCX • Max 5 MB</p>
                            </div>
                            <input type="file" id="cvInput" name="cv" accept=".pdf,.doc,.docx" style="display:none;" onchange="document.getElementById('cvForm').submit()">
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            
            <div id="offresSection" class="page-section">
                <h1 class="section-title">Offres disponibles</h1>

              <?php if($candidat->Competences): ?>
<div style="background:#dbeafe;border:1px solid #bfdbfe;border-radius:12px;padding:.875rem 1.25rem;margin-bottom:1.25rem;display:flex;align-items:center;gap:.75rem;">
    💡 Offres filtrées selon vos compétences : <strong><?php echo e($candidat->Competences); ?></strong>
</div>
<?php endif; ?>




                <form method="GET" action="<?php echo e(route('candidat.dashboard')); ?>" id="filtreForm">
                    <input type="hidden" name="section" value="offres">
                    <div class="filters-box">
                        <div class="filters-title">🔍 Filtres</div>
                        <div class="filter-grid">
                            <select class="filter-select" name="titre" onchange="document.getElementById('filtreForm').submit()">
                                <option value="">Tous les domaines</option>
                                <?php $__currentLoopData = $titres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($t); ?>" <?php echo e(request('titre')==$t?'selected':''); ?>><?php echo e($t); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="comp-wrapper" id="compWrapper">
                                <div class="comp-btn" id="compBtn"><span id="compLabel">Toutes les spécialités</span><span>▾</span></div>
                                <div class="comp-menu" id="compMenu">
                                    <?php
                                        $allComps = ['Frontend'=>['React','Vue.js','Angular','TypeScript','JavaScript','HTML/CSS'],'Backend'=>['Laravel','Symfony','PHP','Node.js','Python','Django','Java','Spring','C#','.NET'],'Mobile'=>['Flutter','React Native','Swift','Kotlin'],'DevOps & Cloud'=>['Docker','Kubernetes','DevOps','AWS','Azure','Linux'],'Base de données'=>['SQL','MySQL','PostgreSQL','MongoDB','Redis'],'Data & IA'=>['Machine Learning','Data Science','TensorFlow','Power BI']];
                                        $selectedCompsPhp = array_filter(explode(',', request('competence','')));
                                    ?>
                                    <?php $__currentLoopData = $allComps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $groupe => $comps): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="comp-group-label"><?php echo e($groupe); ?></div>
                                        <div class="comp-tags-row">
                                            <?php $__currentLoopData = $comps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <span class="comp-tag <?php echo e(in_array($comp,$selectedCompsPhp)?'selected':''); ?>" data-value="<?php echo e($comp); ?>"><?php echo e($comp); ?></span>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <div class="comp-footer">
                                        <button type="button" id="clearCompsBtn" style="font-size:.75rem;color:#ef4444;font-weight:600;background:none;border:none;cursor:pointer;">✕ Effacer tout</button>
                                        <button type="button" id="applyCompsBtn" style="padding:8px 20px;background:linear-gradient(135deg,#1d56a5,#1a3a6b);color:white;border:none;border-radius:8px;font-size:.8rem;font-weight:700;cursor:pointer;">Appliquer ✓</button>
                                    </div>
                                </div>
                                <input type="hidden" name="competence" id="competenceInput" value="<?php echo e(request('competence')); ?>">
                            </div>
                            <select class="filter-select" name="ville" onchange="document.getElementById('filtreForm').submit()">
                                <option value="">Toutes les localisations</option>
                                <?php $__currentLoopData = $villes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($v); ?>" <?php echo e(request('ville')==$v?'selected':''); ?>><?php echo e($v); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <select class="filter-select" name="experience" onchange="document.getElementById('filtreForm').submit()">
                                <option value="">Tous les niveaux</option>
                                <option value="0"  <?php echo e(request('experience')=='0' ?'selected':''); ?>>Débutant (0 an)</option>
                                <option value="1"  <?php echo e(request('experience')=='1' ?'selected':''); ?>>Junior (1+ an)</option>
                                <option value="3"  <?php echo e(request('experience')=='3' ?'selected':''); ?>>Confirmé (3+ ans)</option>
                                <option value="5"  <?php echo e(request('experience')=='5' ?'selected':''); ?>>Senior (5+ ans)</option>
                                <option value="10" <?php echo e(request('experience')=='10'?'selected':''); ?>>Expert (10+ ans)</option>
                            </select>
                        </div>
                        <?php if(request()->hasAny(['titre','competence','ville','experience'])): ?>
                        <div style="margin-top:.75rem;display:flex;align-items:center;gap:1rem;">
                            <a href="<?php echo e(route('candidat.dashboard')); ?>?section=offres" style="font-size:.8rem;color:#ef4444;font-weight:600;text-decoration:none;">✕ Réinitialiser</a>
                            <span style="font-size:.8rem;color:#6b7280;"><?php echo e($offres->total()); ?> résultat(s)</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </form>

                <?php if($offres->count() > 0): ?>
                    <div style="margin-bottom:1rem;color:#6b7280;font-size:.875rem;font-weight:500;">
                        <strong style="color:#1a3a6b;"><?php echo e($offres->total()); ?></strong> offre(s) correspondent à vos compétences
                        <?php if($offres->lastPage() > 1): ?>
                            — page <strong style="color:#1a3a6b;"><?php echo e($offres->currentPage()); ?></strong> / <?php echo e($offres->lastPage()); ?>

                        <?php endif; ?>
                    </div>
                    <div class="offers-grid">
                        <?php $__currentLoopData = $offres; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $offre): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="offer-card">
                            <div class="offer-title"><?php echo e($offre->Titre_Poste); ?></div>
                            <div class="offer-company"><?php echo e($offre->employeur->Entreprise ?? 'N/A'); ?></div>
                            <div class="offer-tags">
                                <span class="offer-tag">💼 <?php echo e($offre->Experience_Min==0?'Débutant':$offre->Experience_Min.' ans'); ?></span>
                                <span class="offer-tag">📍 <?php echo e($offre->Ville); ?></span>
                                <span class="offer-tag">💰 <?php echo e(number_format($offre->Salaire_Estime,0,',',' ')); ?> DT</span>
                                <span class="offer-tag">🔧 <?php echo e(Str::limit($offre->Competences_Requises,20)); ?></span>
                            </div>
                            <div class="offer-actions">
                                <button class="btn-details" onclick="ouvrirDetails(<?php echo e($offre->ID); ?>,'<?php echo e(addslashes($offre->Titre_Poste)); ?>','<?php echo e(addslashes($offre->employeur->Entreprise??'N/A')); ?>','<?php echo e($offre->Ville); ?>',<?php echo e($offre->Salaire_Estime); ?>,<?php echo e($offre->Experience_Min); ?>,'<?php echo e(addslashes($offre->Competences_Requises)); ?>')">Détails</button>
                                <button class="btn-postuler" onclick="ouvrirPostulerDirect(<?php echo e($offre->ID); ?>,'<?php echo e(addslashes($offre->Titre_Poste)); ?>','<?php echo e(addslashes($offre->employeur->Entreprise??'N/A')); ?>')">Postuler</button>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <?php if($offres->lastPage() > 1): ?>
                    <div style="display:flex;justify-content:center;align-items:center;gap:.4rem;margin-top:2rem;flex-wrap:wrap;">
                        <?php if($offres->onFirstPage()): ?>
                            <span class="page-btn disabled">← Préc.</span>
                        <?php else: ?>
                            <a href="<?php echo e($offres->previousPageUrl()); ?>&section=offres" class="page-btn">← Préc.</a>
                        <?php endif; ?>
                        <?php for($p = 1; $p <= $offres->lastPage(); $p++): ?>
                            <?php if($p == $offres->currentPage()): ?>
                                <span class="page-btn active"><?php echo e($p); ?></span>
                            <?php elseif($p == 1 || $p == $offres->lastPage() || abs($p - $offres->currentPage()) <= 2): ?>
                                <a href="<?php echo e($offres->url($p)); ?>&section=offres" class="page-btn"><?php echo e($p); ?></a>
                            <?php elseif(abs($p - $offres->currentPage()) == 3): ?>
                                <span style="color:#9ca3af;">…</span>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <?php if($offres->hasMorePages()): ?>
                            <a href="<?php echo e($offres->nextPageUrl()); ?>&section=offres" class="page-btn">Suiv. →</a>
                        <?php else: ?>
                            <span class="page-btn disabled">Suiv. →</span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                <?php else: ?>
                    <div style="background:white;border-radius:16px;padding:3rem;text-align:center;border:1px solid #c5d8f0;">
                        <div style="font-size:3rem;margin-bottom:1rem;">🔍</div>
                        <p style="color:#6b7280;font-weight:600;">Aucune offre ne correspond à vos compétences.</p>
                        <p style="color:#9ca3af;font-size:.85rem;margin-top:.5rem;">Mettez à jour votre profil pour élargir les résultats.</p>
                        <a href="<?php echo e(route('candidat.formulaire')); ?>" style="display:inline-block;margin-top:1rem;padding:.75rem 1.5rem;background:#1a3a6b;color:white;border-radius:10px;text-decoration:none;font-weight:700;font-size:.875rem;">✏️ Modifier mon profil</a>
                    </div>
                <?php endif; ?>
            </div>

            
            <div id="candidaturesSection" class="page-section">
                <h1 class="section-title">Mes candidatures</h1>
                <?php if($candidatures->count() > 0): ?>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.75rem;">
                    <div style="background:white;border-radius:14px;padding:1.25rem;box-shadow:0 2px 12px rgba(29,86,165,.07);text-align:center;border:1px solid #c5d8f0;">
                        <div style="font-size:1.75rem;font-weight:800;color:#1a3a6b;"><?php echo e($candidatures->count()); ?></div>
                        <div style="font-size:.8rem;color:#6b7280;margin-top:4px;">Total</div>
                    </div>
                    <div style="background:white;border-radius:14px;padding:1.25rem;box-shadow:0 2px 12px rgba(29,86,165,.07);text-align:center;border:1px solid #c5d8f0;">
                        <div style="font-size:1.75rem;font-weight:800;color:#16a34a;"><?php echo e($candidatures->where('statut','accepte')->count()); ?></div>
                        <div style="font-size:.8rem;color:#6b7280;margin-top:4px;">Acceptées</div>
                    </div>
                    <div style="background:white;border-radius:14px;padding:1.25rem;box-shadow:0 2px 12px rgba(29,86,165,.07);text-align:center;border:1px solid #c5d8f0;">
                        <div style="font-size:1.75rem;font-weight:800;color:#f59e0b;"><?php echo e($candidatures->where('statut','en_attente')->count()); ?></div>
                        <div style="font-size:.8rem;color:#6b7280;margin-top:4px;">En attente</div>
                    </div>
                </div>
                <div style="background:white;border-radius:16px;box-shadow:0 2px 12px rgba(29,86,165,.07);overflow:hidden;border:1px solid #c5d8f0;">
                    <table style="width:100%;border-collapse:collapse;">
                        <thead><tr style="background:#f0f4f8;border-bottom:2px solid #c5d8f0;">
                            <th style="padding:1rem 1.25rem;text-align:left;font-size:.8rem;font-weight:700;color:#1a3a6b;">Poste</th>
                            <th style="padding:1rem 1.25rem;text-align:left;font-size:.8rem;font-weight:700;color:#1a3a6b;">Entreprise</th>
                            <th style="padding:1rem 1.25rem;text-align:left;font-size:.8rem;font-weight:700;color:#1a3a6b;">Date</th>
                            <th style="padding:1rem 1.25rem;text-align:left;font-size:.8rem;font-weight:700;color:#1a3a6b;">Statut</th>
                        </tr></thead>
                        <tbody>
                            <?php $__currentLoopData = $candidatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr style="border-bottom:1px solid #f0f4f8;" onmouseover="this.style.background='#f7faff'" onmouseout="this.style.background='white'">
                                <td style="padding:1rem 1.25rem;font-weight:700;color:#1a3a6b;font-size:.875rem;"><?php echo e($c->offre->Titre_Poste??'-'); ?></td>
                                <td style="padding:1rem 1.25rem;color:#6b7280;font-size:.875rem;"><?php echo e($c->offre->employeur->Entreprise??'-'); ?></td>
                                <td style="padding:1rem 1.25rem;color:#6b7280;font-size:.875rem;"><?php echo e(\Carbon\Carbon::parse($c->created_at)->format('d/m/Y')); ?></td>
                                <td style="padding:1rem 1.25rem;">
                                    <?php if($c->statut=='accepte'): ?><span style="padding:5px 14px;background:#dcfce7;color:#16a34a;border-radius:20px;font-size:.75rem;font-weight:700;">✓ Acceptée</span>
                                    <?php elseif($c->statut=='refuse'): ?><span style="padding:5px 14px;background:#fee2e2;color:#dc2626;border-radius:20px;font-size:.75rem;font-weight:700;">✕ Refusée</span>
                                    <?php else: ?><span style="padding:5px 14px;background:#fef3c7;color:#d97706;border-radius:20px;font-size:.75rem;font-weight:700;">⏳ En attente</span><?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <div style="background:white;border-radius:16px;padding:3rem;text-align:center;box-shadow:0 2px 12px rgba(29,86,165,.07);border:1px solid #c5d8f0;">
                    <div style="font-size:3rem;margin-bottom:1rem;">📭</div>
                    <p style="color:#6b7280;">Vous n'avez pas encore envoyé de candidature.</p>
                    <p style="margin-top:.75rem;color:#1d56a5;font-weight:600;cursor:pointer;" onclick="showSection('offresSection',document.querySelectorAll('.menu-item')[2])">Voir les offres →</p>
                </div>
                <?php endif; ?>
            </div>

            
            <div id="notificationsSection" class="page-section">
                <h1 class="section-title">Notifications</h1>
                <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="notification-item <?php echo e($notif->lu?'':'notification-unread'); ?>">
                    <div class="notification-header"><div class="notification-title">🔔 Notification</div><div class="notification-time"><?php echo e(\Carbon\Carbon::parse($notif->created_at)->format('d/m/Y')); ?></div></div>
                    <div class="notification-body"><?php echo e($notif->message); ?></div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div id="modalDetails" class="modal-overlay">
                <div class="modal-box">
                    <button class="modal-close" onclick="fermerModal('modalDetails')">✕</button>
                    <div class="modal-header"><h2 id="detailTitre"></h2><p id="detailEntreprise"></p></div>
                    <div class="modal-body">
                        <div class="detail-tags" id="detailTags"></div>
                        <div class="modal-section-label" style="margin-top:0;">Description du poste</div>
                        <p style="color:#4b5563;font-size:.875rem;line-height:1.7;">Nous recherchons un talent passionné pour rejoindre notre équipe.</p>
                        <div class="modal-section-label">Compétences requises</div>
                        <div id="detailCompetences"></div>
                        <div class="modal-section-label">Vos missions</div>
                        <div>
                            <div class="mission-item"><span class="check-icon">✓</span><span>Concevoir et développer des solutions techniques performantes</span></div>
                            <div class="mission-item"><span class="check-icon">✓</span><span>Participer aux choix techniques et architecturaux</span></div>
                            <div class="mission-item"><span class="check-icon">✓</span><span>Assurer la qualité du code via tests et revues</span></div>
                            <div class="mission-item"><span class="check-icon">✓</span><span>Collaborer avec les équipes produit et design</span></div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-fermer" onclick="fermerModal('modalDetails')">Fermer</button>
                        <button class="btn-postuler-main" onclick="ouvrirPostuler()">✅ Postuler maintenant</button>
                    </div>
                </div>
            </div>

            
            <div id="modalPostuler" class="modal-overlay">
                <div class="modal-box">
                    <button class="modal-close" onclick="fermerModal('modalPostuler')">✕</button>
                    <div class="modal-header"><h2>Postuler à l'offre</h2><p id="postulerTitre"></p></div>
                    <div class="modal-body">
                        <div class="modal-section-label" style="margin-top:0;">Informations personnelles</div>
                        <div class="form-row">
                            <div class="form-group-post"><label>Prénom <span class="required-star">*</span></label><input type="text" value="<?php echo e($candidat->Prenom); ?>" readonly></div>
                            <div class="form-group-post"><label>Nom <span class="required-star">*</span></label><input type="text" value="<?php echo e($candidat->Nom); ?>" readonly></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group-post"><label>Email <span class="required-star">*</span></label><input type="text" value="<?php echo e($candidat->Email); ?>" readonly></div>
                            <div class="form-group-post"><label>Téléphone</label><input type="text" id="postTel" value="<?php echo e($candidat->Telephone??''); ?>" placeholder="+216 XX XXX XXX"></div>
                        </div>
                        <div class="modal-section-label">CV</div>
                        <div class="form-group-post">
                            <?php if($candidat->cv_path): ?>
                                <div style="padding:12px;background:#dbeafe;border:1px solid #c5d8f0;border-radius:10px;font-size:.8rem;color:#1a3a6b;font-weight:600;">✅ <?php echo e($candidat->cv_nom); ?></div>
                            <?php else: ?>
                                <div style="padding:12px;background:#fff3cd;border:1px solid #ffc107;border-radius:10px;font-size:.8rem;color:#856404;">⚠️ Aucun CV — <a href="#" onclick="fermerModal('modalPostuler');showSection('profileSection',document.querySelectorAll('.menu-item')[1]);" style="color:#1d56a5;font-weight:600;">Téléchargez d'abord dans Mon Profil</a></div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn-fermer" onclick="fermerModal('modalPostuler')">Annuler</button>
                        <button class="btn-envoyer" onclick="envoyerCandidature()">✅ Envoyer ma candidature</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
let offreActive = null;
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('section') === 'offres') {
    document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
    document.getElementById('offresSection').classList.add('active');
    document.querySelectorAll('.menu-item')[2].classList.add('active');
}
function showSection(sectionId, el) {
    document.querySelectorAll('.page-section').forEach(s => s.classList.remove('active'));
    document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
    document.getElementById(sectionId).classList.add('active');
    if (el) el.classList.add('active');
}
function ouvrirDetails(id, titre, entrepriseNom, ville, salaire, experience, competences) {
    offreActive = { id, titre, entrepriseNom };
    document.getElementById('detailTitre').textContent = titre;
    document.getElementById('detailEntreprise').textContent = entrepriseNom;
    document.getElementById('detailTags').innerHTML = `<span class="detail-tag">💼 ${experience==0?'Débutant':experience+' ans min'}</span><span class="detail-tag">📍 ${ville}</span><span class="detail-tag">💰 ${new Intl.NumberFormat('fr-FR').format(salaire)} DT</span>`;
    document.getElementById('detailCompetences').innerHTML = competences.split(',').map(c=>`<span class="comp-tag-modal">${c.trim()}</span>`).join('');
    document.getElementById('modalDetails').style.display = 'flex';
}
function ouvrirPostulerDirect(id, titre, entrepriseNom) {
    offreActive = { id, titre, entrepriseNom };
    ouvrirPostuler();
}
function ouvrirPostuler() {
    fermerModal('modalDetails');
    document.getElementById('postulerTitre').textContent = offreActive ? offreActive.titre + ' • ' + offreActive.entrepriseNom : '';
    document.getElementById('modalPostuler').style.display = 'flex';
}
function fermerModal(id) { document.getElementById(id).style.display = 'none'; }
function envoyerCandidature() {
    fetch('<?php echo e(route("candidat.candidature.store")); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
        },
        body: JSON.stringify({ offre_id: offreActive.id })
    })
    .then(r => r.json())
    .then(data => {
        if (!data.success) { alert('⚠️ ' + (data.message || 'Erreur !')); return; }
        fermerModal('modalPostuler');
        alert('✅ Candidature envoyée !');
        location.reload();
    })
    .catch(err => { alert('Erreur réseau : ' + err.message); });
}
document.getElementById('modalDetails').addEventListener('click', function(e) { if(e.target===this) fermerModal('modalDetails'); });
document.getElementById('modalPostuler').addEventListener('click', function(e) { if(e.target===this) fermerModal('modalPostuler'); });
document.addEventListener('DOMContentLoaded', function() {
    const compBtn=document.getElementById('compBtn'),compMenu=document.getElementById('compMenu'),compLabel=document.getElementById('compLabel'),compInput=document.getElementById('competenceInput');
    const selected=new Set((compInput.value||'').split(',').map(s=>s.trim()).filter(s=>s!==''));
    updateCompLabel();
    compBtn.addEventListener('click',function(e){e.stopPropagation();compMenu.style.display=compMenu.style.display==='block'?'none':'block';});
    compMenu.addEventListener('click',function(e){e.stopPropagation();});
    document.querySelectorAll('.comp-tag').forEach(function(tag){tag.addEventListener('click',function(){const val=this.dataset.value;if(selected.has(val)){selected.delete(val);this.classList.remove('selected');}else{selected.add(val);this.classList.add('selected');}updateCompLabel();});});
    document.getElementById('clearCompsBtn').addEventListener('click',function(){selected.clear();document.querySelectorAll('.comp-tag').forEach(t=>t.classList.remove('selected'));updateCompLabel();});
    document.getElementById('applyCompsBtn').addEventListener('click',function(){compInput.value=[...selected].join(',');compMenu.style.display='none';document.getElementById('filtreForm').submit();});
    document.addEventListener('click',function(){compMenu.style.display='none';});
    function updateCompLabel(){if(selected.size===0){compLabel.textContent='Toutes les spécialités';compBtn.style.color='#374151';compBtn.style.borderColor='#c5d8f0';}else if(selected.size===1){compLabel.textContent=[...selected][0];compBtn.style.color='#1a3a6b';compBtn.style.borderColor='#1d56a5';}else{compLabel.textContent=selected.size+' spécialités sélectionnées';compBtn.style.color='#1a3a6b';compBtn.style.borderColor='#1d56a5';}}
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/dashboard/candidat.blade.php ENDPATH**/ ?>