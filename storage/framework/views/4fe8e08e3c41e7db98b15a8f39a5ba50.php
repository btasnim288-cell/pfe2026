<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Compléter mon profil — CV Match</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f4f8;
            min-height: 100vh;
            display: flex;
        }

        /* ══ SIDEBAR ══ */
        .sidebar {
            width: 260px; position: fixed; top: 0; left: 0; height: 100vh;
            background: #fff; border-right: 2px solid #c5d8f0;
            box-shadow: inset -4px 0 10px rgba(29,86,165,.06);
            padding: 1.5rem; display: flex; flex-direction: column; z-index: 50;
        }
        .sidebar-brand { margin-bottom: 2rem; padding-bottom: 1.5rem; border-bottom: 1px solid #c5d8f0; }
        .sidebar-brand h1 { font-size: 1.3rem; font-weight: 800; color: #1a3a6b; }
        .sidebar-brand p  { font-size: .72rem; color: #6b7280; margin-top: 3px; }

        .nav-list { display: flex; flex-direction: column; gap: .35rem; flex: 1; }
        .nav-item {
            display: flex; align-items: center; gap: .65rem;
            padding: .7rem .9rem; border-radius: .5rem;
            color: #374151; font-size: .88rem; font-weight: 500;
            text-decoration: none; transition: all .2s; margin-bottom: .2rem;
        }
        .nav-item:hover  { background: #dbeafe; color: #1a3a6b; transform: translateX(4px); }
        .nav-item.active { background: linear-gradient(135deg, #1d56a5, #1a3a6b); color: #fff; box-shadow: 0 4px 12px rgba(29,86,165,.35); }
        .nav-item .icon  { font-size: 1.1rem; width: 20px; text-align: center; }
        .notif-badge { background: #ef4444; color: #fff; border-radius: 9999px; padding: .1rem .5rem; font-size: .7rem; font-weight: 700; margin-left: auto; }

        .sidebar-footer { margin-top: auto; padding-top: 1rem; border-top: 1px solid #c5d8f0; }
        .admin-info { display: flex; align-items: center; gap: .6rem; margin-bottom: .75rem; }
        .admin-avatar {
            width: 36px; height: 36px; border-radius: 50%;
            background: linear-gradient(135deg, #1d56a5, #1a3a6b);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; font-size: .9rem; color: #fff; flex-shrink: 0;
        }
        .admin-name { font-size: .85rem; font-weight: 600; color: #1a3a6b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        /* ══ MAIN ══ */
        .main-content {
            margin-left: 260px; flex: 1;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 2.5rem; min-height: 100vh;
        }

        /* ══ CARD ══ */
        .carte {
            background: #fff; border-radius: 16px;
            box-shadow: 0 4px 24px rgba(29,86,165,.1);
            width: 100%; max-width: 680px; overflow: hidden;
            border: 1px solid #c5d8f0;
        }

        .carte-header { background: #1a3a6b; padding: 28px 36px; }
        .carte-header h1 { font-size: 1.5rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .carte-header p  { color: #bfdbfe; font-size: .875rem; }

        .carte-body { padding: 36px; }

        /* ══ FORM ══ */
        .champ { margin-bottom: 20px; }

        label { display: block; font-weight: 600; color: #374151; margin-bottom: 7px; font-size: .875rem; }
        label .obligatoire { color: #ef4444; margin-left: 2px; }

        input[type=text], input[type=number], select {
            width: 100%; padding: 12px 16px;
            border: 1.5px solid #c5d8f0; border-radius: 10px;
            font-size: .9rem; background: #f7faff;
            transition: all .2s; font-family: inherit; color: #1f2937;
        }
        input:focus, select:focus {
            outline: none; border-color: #1d56a5; background: #fff;
            box-shadow: 0 0 0 4px rgba(29,86,165,.1);
        }

        .deux-colonnes { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }

        .erreur { color: #ef4444; font-size: .8rem; margin-top: 5px; }
        .alerte-erreur {
            background: #fee2e2; border: 1px solid #fecaca; color: #dc2626;
            padding: 14px 18px; border-radius: 10px; margin-bottom: 24px; font-size: .875rem;
        }

        /* ══ TAGS compétences ══ */
        .tags-competences { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; min-height: 36px; }
        .tag {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; background: #dbeafe; border: 1px solid #c5d8f0;
            border-radius: 20px; font-size: .8rem; font-weight: 600; color: #1a3a6b;
        }
        .tag button { background: none; border: none; cursor: pointer; color: #ef4444; font-size: 1rem; line-height: 1; padding: 0; }
        .ligne-ajout { display: flex; gap: 10px; }
        .ligne-ajout input { flex: 1; }
        .btn-ajouter {
            padding: 12px 20px; background: #1a3a6b; color: #fff;
            border: none; border-radius: 10px; cursor: pointer;
            font-weight: 600; white-space: nowrap; font-size: .875rem;
            transition: background .2s;
        }
        .btn-ajouter:hover { background: #1d56a5; }

        .divider { border: none; border-top: 1px solid #e8eef6; margin: 28px 0; }

        .btn-soumettre {
            width: 100%; padding: 15px; background: #1a3a6b; color: #fff;
            border: none; border-radius: 10px; font-size: 1rem; font-weight: 700;
            cursor: pointer; transition: all .2s; letter-spacing: .3px;
        }
        .btn-soumettre:hover { background: #1d56a5; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(29,86,165,.3); }

        .section-title {
            font-size: .75rem; font-weight: 700; text-transform: uppercase;
            letter-spacing: .8px; color: #1d56a5; margin-bottom: 16px;
            padding-bottom: 8px; border-bottom: 2px solid #dbeafe;
        }

        .btn { display: inline-flex; align-items: center; justify-content: center; gap: .35rem; padding: .6rem 1.2rem; border-radius: .5rem; font-size: .875rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all .2s; font-family: inherit; }
        .btn-secondary { background: #e8eef6; color: #374151; } .btn-secondary:hover { background: #d0ddf0; }
        .btn-sm   { padding: .35rem .8rem; font-size: .8rem; }
        .btn-full { width: 100%; justify-content: center; }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; padding: 20px; }
            .deux-colonnes { grid-template-columns: 1fr; }
            .carte-body { padding: 24px 20px; }
        }
    </style>
</head>
<body>

    
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>🎯 CV Match</h1>
        </div>

        <nav class="nav-list">
            <a href="<?php echo e(route('candidat.dashboard')); ?>" class="nav-item <?php echo e(request()->routeIs('candidat.dashboard') ? 'active' : ''); ?>">
                <span class="icon">📊</span> Dashboard Oprérationnel
            </a>
            <a href="<?php echo e(route('candidat.formulaire')); ?>" class="nav-item <?php echo e(request()->routeIs('candidat.formulaire') ? 'active' : ''); ?>">
                <span class="icon">👤</span> Mon Profil
            </a>
            <a href="/candidat/offres" class="nav-item <?php echo e(request()->is('candidat/offres*') ? 'active' : ''); ?>">
                <span class="icon">💼</span> Offres disponibles
            </a>
            <a href="<?php echo e(route('candidat.candidatures.index')); ?>" class="nav-item <?php echo e(request()->routeIs('candidat.candidatures*') ? 'active' : ''); ?>">
                <span class="icon">📋</span> Mes candidatures
            </a>
            <a href="<?php echo e(route('candidat.notifications.index')); ?>" class="nav-item <?php echo e(request()->routeIs('candidat.notifications*') ? 'active' : ''); ?>">
                <span class="icon">🔔</span> Notifications
                <?php
                    $candidat   = Auth::guard('candidat')->user();
                    $candidatId = $candidat->ID ?? $candidat->id;
                    $unread     = \Illuminate\Support\Facades\DB::table('notifications')
                                    ->where('candidat_id', $candidatId)
                                    ->where('lu', 0)->count();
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
                <button type="submit" class="btn btn-secondary btn-full btn-sm">🚪 Déconnexion</button>
            </form>
        </div>
    </aside>

    
    <main class="main-content">
        <div class="carte">

            <div class="carte-header">
                <h1>Compléter mon profil</h1>
                <p>Ces informations nous permettent de vous proposer des offres adaptées</p>
            </div>

            <div class="carte-body">

                <?php if($errors->any()): ?>
                    <div class="alerte-erreur">
                        <strong>Veuillez corriger les erreurs :</strong>
                        <ul style="margin-top:8px;padding-left:18px">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $erreur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($erreur); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php
                    // ✅ Données existantes du candidat comme fallback
                    $c = Auth::guard('candidat')->user();
                ?>

                <form method="POST" action="<?php echo e(route('candidat.formulaire.enregistrer')); ?>">
                    <?php echo csrf_field(); ?>

                    <p class="section-title">👤 Identité</p>
                    <div class="deux-colonnes">
                        <div class="champ">
                            <label>Nom <span class="obligatoire">*</span></label>
                            
                            <input type="text" name="Nom"
                                   value="<?php echo e(old('Nom', $c->Nom ?? '')); ?>" required>
                            <?php $__errorArgs = ['Nom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="champ">
                            <label>Prénom <span class="obligatoire">*</span></label>
                            <input type="text" name="Prenom"
                                   value="<?php echo e(old('Prenom', $c->Prenom ?? '')); ?>" required>
                            <?php $__errorArgs = ['Prenom'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <hr class="divider">

                    <p class="section-title">🎓 Formation & Expérience</p>
                    <div class="champ">
                        <label>Niveau d'étude <span class="obligatoire">*</span></label>
                        <select name="Niveau_Etude" required>
                            <?php $__currentLoopData = ['Bac', 'Bac+2', 'Bac+3 (Licence)', 'Bac+4', 'Bac+5 (Master)', 'Ingénieur', 'Doctorat']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $niveau): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($niveau); ?>"
                                    <?php echo e(old('Niveau_Etude', $c->Niveau_Etude ?? '') === $niveau ? 'selected' : ''); ?>>
                                    <?php echo e($niveau); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['Niveau_Etude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="champ">
                        <label>Années d'expérience <span class="obligatoire">*</span></label>
                        <select name="Experience_Annees" required>
                            <option value="">-- Sélectionnez --</option>
                            <?php $__currentLoopData = ['0' => "Moins d'1 an (Débutant)", '1' => '1 an', '2' => '2 ans', '3' => '3 ans', '5' => '5 ans', '10' => '10 ans et plus']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valeur => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($valeur); ?>"
                                    <?php echo e(old('Experience_Annees', $c->Experience_Annees ?? '') == $valeur ? 'selected' : ''); ?>>
                                    <?php echo e($label); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['Experience_Annees'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <hr class="divider">

                    <p class="section-title">💼 Compétences</p>
                    <div class="champ">
                        <label>Compétences <span class="obligatoire">*</span></label>
                        <div class="ligne-ajout">
                            <input type="text" id="inputCompetence">
                            <button type="button" class="btn-ajouter" onclick="ajouterCompetence()">+ Ajouter</button>
                        </div>
                        <div class="tags-competences" id="tagsCompetences"></div>
                        <div id="champsHiddenCompetences"></div>
                        <?php $__errorArgs = ['Competences'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <hr class="divider">

                    <p class="section-title">🔍 Recherche d'emploi</p>
                    <div class="champ">
                        <label>Type de contrat recherché <span class="obligatoire">*</span></label>
                        <select name="contrat" required>
                            <?php $__currentLoopData = ['Freelance', 'Stage', 'Alternance']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $contrat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($contrat); ?>"
                                    <?php echo e(old('contrat', $c->contrat ?? '') === $contrat ? 'selected' : ''); ?>>
                                    <?php echo e($contrat); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php $__errorArgs = ['contrat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="deux-colonnes">
                        <div class="champ">
                            <label>Ville <span class="obligatoire">*</span></label>
                            <input type="text" name="Ville"
                                   value="<?php echo e(old('Ville', $c->Ville ?? '')); ?>"
                                  required>
                            <?php $__errorArgs = ['Ville'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="champ">
                            <label>Télétravail <span class="obligatoire">*</span></label>
                            <select name="remote" required>
                                <?php $__currentLoopData = ['non' => 'Présentiel uniquement', 'hybride' => 'Hybride', 'full' => 'Full remote', 'flexible' => 'Flexible']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $valeur => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($valeur); ?>"
                                        <?php echo e(old('remote', $c->remote ?? '') === $valeur ? 'selected' : ''); ?>>
                                        <?php echo e($label); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['remote'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="erreur"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>

                    <button type="submit" class="btn-soumettre">
                        Enregistrer et accéder à mon espace →
                    </button>
                </form>
            </div>
        </div>
    </main>

<script>
    let competences = [];

    // ✅ Pré-remplir les compétences existantes depuis la BDD
    <?php
        $existingComps = old('Competences', $c->Competences ?? '');
    ?>
    const existingComps = "<?php echo e($existingComps); ?>";
    if (existingComps.trim()) {
        competences = existingComps.split(',').map(c => c.trim()).filter(c => c);
        afficherTags();
    }

    function ajouterCompetence() {
        const input = document.getElementById('inputCompetence');
        const valeur = input.value.trim();
        if (!valeur) return;
        if (!competences.includes(valeur)) { competences.push(valeur); afficherTags(); }
        input.value = ''; input.focus();
    }

    function supprimerCompetence(index) {
        competences.splice(index, 1); afficherTags();
    }

    function afficherTags() {
        document.getElementById('tagsCompetences').innerHTML = competences.map((c, i) => `
            <span class="tag">${c}<button type="button" onclick="supprimerCompetence(${i})">×</button></span>
        `).join('');
        document.getElementById('champsHiddenCompetences').innerHTML =
            `<input type="hidden" name="Competences" value="${competences.join(', ')}">`;
    }

    document.getElementById('inputCompetence').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') { e.preventDefault(); ajouterCompetence(); }
    });
</script>
</body>
</html>
<?php /**PATH C:\wamp64\www\bi\resources\views/candidat/formulaire.blade.php ENDPATH**/ ?>