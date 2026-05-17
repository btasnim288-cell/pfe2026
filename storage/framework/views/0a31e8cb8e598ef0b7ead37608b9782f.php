

<?php $__env->startSection('title', 'Résultats du Matching'); ?>
<?php $__env->startSection('subtitle', 'Offre : ' . $offre->Titre_Poste . ' — ' . ($offre->employeur->Entreprise ?? '')); ?>

<?php $__env->startSection('content'); ?>

    
    <?php if(session('success')): ?>
    <div id="flashMsg" style="background:#064e3b;border:1px solid #059669;color:#6ee7b7;border-radius:.75rem;padding:1rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem">
        <span style="font-size:1.1rem">✅</span>
        <span><?php echo e(session('success')); ?></span>
        <button onclick="document.getElementById('flashMsg').remove()" style="margin-left:auto;background:none;border:none;color:#6ee7b7;cursor:pointer;font-size:1.1rem">×</button>
    </div>
    <?php endif; ?>

    
    <div style="background:#1e293b;border:1px solid #334155;border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1.5rem;display:flex;justify-content:space-between;align-items:center">
        <div>
            <div style="font-size:1.2rem;font-weight:700;color:#f1f5f9">
                🎯 <?php echo e($offre->Titre_Poste); ?>

            </div>
            <div style="font-size:.82rem;color:#64748b;margin-top:.25rem">
                🏢 <?php echo e($offre->employeur->Entreprise ?? '—'); ?> &nbsp;·&nbsp;
                📍 <?php echo e($offre->Ville); ?> &nbsp;·&nbsp;
                💼 <?php echo e($offre->Experience_Min); ?> an(s) min.
            </div>
            <div style="margin-top:.5rem">
                <?php $__currentLoopData = explode(',', $offre->Competences_Requises ?? ''); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span style="background:#1e3a5f;color:#93c5fd;padding:.15rem .5rem;border-radius:.25rem;font-size:.72rem;display:inline-block;margin:.1rem">
                        <?php echo e(trim($comp)); ?>

                    </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <a href="<?php echo e(route('admin.matching.index')); ?>" class="btn btn-secondary">
            ← Retour
        </a>
    </div>

    
    <?php
        $totalR     = count($resultats);
        $excellents = collect($resultats)->where('score', '>=', 80)->count();
        $bons       = collect($resultats)->whereBetween('score', [60, 79])->count();
        $faibles    = collect($resultats)->where('score', '<', 60)->count();
    ?>

    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
        <div style="background:#1e293b;border:1px solid #334155;border-radius:.75rem;padding:1rem;text-align:center">
            <div style="font-size:1.75rem;font-weight:800;color:#818cf8" id="statTotal"><?php echo e($totalR); ?></div>
            <div style="font-size:.78rem;color:#64748b;margin-top:.2rem">Total analysés</div>
        </div>
        <div style="background:#064e3b;border:1px solid #059669;border-radius:.75rem;padding:1rem;text-align:center">
            <div style="font-size:1.75rem;font-weight:800;color:#6ee7b7"><?php echo e($excellents); ?></div>
            <div style="font-size:.78rem;color:#059669;margin-top:.2rem">Excellents (≥ 80%)</div>
        </div>
        <div style="background:#422006;border:1px solid #d97706;border-radius:.75rem;padding:1rem;text-align:center">
            <div style="font-size:1.75rem;font-weight:800;color:#fcd34d"><?php echo e($bons); ?></div>
            <div style="font-size:.78rem;color:#d97706;margin-top:.2rem">Bons (60-79%)</div>
        </div>
        <div style="background:#7f1d1d;border:1px solid #dc2626;border-radius:.75rem;padding:1rem;text-align:center">
            <div style="font-size:1.75rem;font-weight:800;color:#fca5a5"><?php echo e($faibles); ?></div>
            <div style="font-size:.78rem;color:#dc2626;margin-top:.2rem">Faibles (&lt; 60%)</div>
        </div>
    </div>

    
    <form method="POST" action="<?php echo e(route('admin.matching.envoyer')); ?>" id="sendForm">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="offre_id" value="<?php echo e($offre->ID); ?>">

        <div class="card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.25rem">
                <div>
                    <h3 style="margin:0">📊 Candidats classés par score</h3>
                    <p style="font-size:.78rem;color:#64748b;margin-top:.2rem">
                        Sélectionnez les candidats à envoyer à <strong style="color:#a5b4fc"><?php echo e($offre->employeur->Entreprise ?? 'l\'entreprise'); ?></strong>
                    </p>
                </div>
                <div style="display:flex;gap:.75rem;align-items:center">
                    <button type="button" onclick="toutSelectionner()" id="btnTout" class="btn btn-secondary btn-sm">
                        ☑️ Tout sélectionner
                    </button>
                   
                    <button type="button" onclick="envoyerSelection()" class="btn btn-success" style="padding:.65rem 1.5rem">
                        📨 Envoyer à <?php echo e($offre->employeur->Entreprise ?? 'l\'entreprise'); ?>

                    </button>
                </div>
            </div>

            
            <div id="listeCandidats">
            <?php $__currentLoopData = $resultats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $c      = $r['candidat'];
                $sc     = $r['score'];
                $cls    = $sc >= 80 ? 'score-high' : ($sc >= 60 ? 'score-mid' : 'score-low');
                $border = $sc >= 80 ? '#059669' : ($sc >= 60 ? '#d97706' : '#dc2626');
                $bg     = $sc >= 80 ? 'rgba(5,150,105,.06)' : ($sc >= 60 ? 'rgba(217,119,6,.06)' : 'rgba(220,38,38,.04)');
                $colors = ['av-1','av-2','av-3','av-4'];
            ?>

            <div style="
                background:<?php echo e($bg); ?>;
                border:1px solid <?php echo e($border); ?>33;
                border-radius:.6rem;padding:.9rem 1.1rem;
                margin-bottom:.6rem;display:flex;align-items:center;gap:1rem;
                transition:all .3s;
            " class="cand-row" data-id="<?php echo e($c->ID); ?>">

                
                <input type="checkbox" name="candidat_ids[]" value="<?php echo e($c->ID); ?>"
                       class="cand-check"
                       style="width:18px;height:18px;accent-color:#6366f1;flex-shrink:0;cursor:pointer">

                
                <span style="font-size:.75rem;font-weight:800;color:#6366f1;width:24px;text-align:center;flex-shrink:0" class="rang">
                    #<?php echo e($loop->iteration); ?>

                </span>

                
                <div class="av <?php echo e($colors[$loop->index % 4]); ?>" style="flex-shrink:0">
                    <?php echo e(strtoupper(substr($c->Prenom??'',0,1).substr($c->Nom??'',0,1))); ?>

                </div>

                
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap">
                        <span style="font-size:.9rem;font-weight:700;color:#e2e8f0">
                            <?php echo e($c->Prenom); ?> <?php echo e($c->Nom); ?>

                        </span>
                        <span class="score-pill <?php echo e($cls); ?>"><?php echo e($sc); ?>%</span>
                        <?php if($c->Niveau_Etude): ?>
                            <span class="badge badge-blue"><?php echo e($c->Niveau_Etude); ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="font-size:.78rem;color:#64748b;margin-top:.2rem">
                        📍 <?php echo e($c->Ville ?? '—'); ?>

                        &nbsp;·&nbsp; 💼 <?php echo e($c->Experience_Annees); ?> an(s)
                        <?php if($c->Email): ?> &nbsp;·&nbsp; 📧 <?php echo e($c->Email); ?> <?php endif; ?>
                    </div>
                    <?php if(!empty(array_filter(explode(',', $c->Competences??'')))): ?>
                    <div style="margin-top:.35rem;display:flex;flex-wrap:wrap;gap:.25rem">
                        <?php $__currentLoopData = array_slice(array_filter(array_map('trim',explode(',', $c->Competences??''))), 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <span style="background:#1e3a5f;color:#93c5fd;padding:.1rem .4rem;border-radius:.25rem;font-size:.68rem">
                                <?php echo e($comp); ?>

                            </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div style="width:120px;flex-shrink:0">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.25rem">
                        <span style="font-size:.68rem;color:#64748b">Score</span>
                        <span style="font-size:.68rem;font-weight:700;color:<?php echo e($border); ?>"><?php echo e($sc); ?>%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-fill" style="width:<?php echo e($sc); ?>%;background:<?php echo e($border); ?>"></div>
                    </div>
                </div>

            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div id="zoneVide" style="display:none;text-align:center;padding:3rem;color:#475569">
                <div style="font-size:2.5rem;margin-bottom:.75rem">✅</div>
                <p>Tous les candidats ont été envoyés.</p>
                <a href="<?php echo e(route('admin.matching.index')); ?>" class="btn btn-secondary" style="margin-top:1rem">← Retour au matching</a>
            </div>

            <?php if(empty($resultats)): ?>
                <div style="text-align:center;padding:3rem;color:#475569">
                    <div style="font-size:2.5rem;margin-bottom:.75rem">🔍</div>
                    <p>Aucun candidat dans la base</p>
                </div>
            <?php endif; ?>
        </div>

        
        <?php if(!empty($resultats)): ?>
        <div style="position:sticky;bottom:1rem;background:#1e293b;border:1px solid #334155;border-radius:.75rem;padding:1rem 1.5rem;display:flex;justify-content:space-between;align-items:center;box-shadow:0 8px 24px rgba(0,0,0,.4)">
            <span style="font-size:.85rem;color:#94a3b8">
                <span id="selectedCount">0</span> candidat(s) sélectionné(s)
            </span>
            <button type="button" onclick="envoyerSelection()" class="btn btn-success" style="padding:.75rem 2rem;font-size:1rem">
                📨 Envoyer à <?php echo e($offre->employeur->Entreprise ?? 'l\'entreprise'); ?>

            </button>
        </div>
        <?php endif; ?>

    </form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function updateCount() {
        const n = document.querySelectorAll('.cand-check:checked').length;
        document.getElementById('selectedCount').textContent = n;
    }

    function toutSelectionner() {
        const tous = document.querySelectorAll('.cand-check');
        const tousCoches = [...tous].every(c => c.checked);
        tous.forEach(c => c.checked = !tousCoches);
        updateCount();
    }

    function selectionnerExcellents() {
        document.querySelectorAll('.cand-check').forEach(c => c.checked = false);
        document.querySelectorAll('.cand-row').forEach(row => {
            const pill = row.querySelector('.score-high');
            const cb   = row.querySelector('.cand-check');
            if (pill && cb) cb.checked = true;
        });
        updateCount();
    }

    function envoyerSelection() {
        const coches = document.querySelectorAll('.cand-check:checked');

        if (coches.length === 0) {
            alert('Veuillez sélectionner au moins un candidat.');
            return;
        }

        // Récupérer les IDs cochés
        const ids = [...coches].map(c => c.value);

        // Appel AJAX
        const offreId = document.querySelector('input[name="offre_id"]').value;
        const token   = document.querySelector('input[name="_token"]').value;

        fetch('<?php echo e(route("admin.matching.envoyer")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: JSON.stringify({ offre_id: offreId, candidat_ids: ids })
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                // Retirer visuellement les candidats envoyés
                ids.forEach(id => {
                    const row = document.querySelector(`.cand-row[data-id="${id}"]`);
                    if (row) {
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(30px)';
                        setTimeout(() => row.remove(), 300);
                    }
                });

                // Afficher message succès inline
                afficherSucces(`✅ ${ids.length} candidat(s) envoyé(s) à ${data.entreprise}`);

                // Mettre à jour le compteur
                setTimeout(() => {
                    updateCount();
                    // Si plus aucun candidat, afficher zone vide
                    if (document.querySelectorAll('.cand-row').length === 0) {
                        document.getElementById('zoneVide').style.display = 'block';
                    }
                }, 350);
            } else {
                alert('Erreur : ' + (data.message ?? 'Une erreur est survenue.'));
            }
        })
        .catch(() => alert('Erreur réseau. Veuillez réessayer.'));
    }

    function afficherSucces(msg) {
        // Supprimer ancien message s'il existe
        const old = document.getElementById('flashMsg');
        if (old) old.remove();

        const div = document.createElement('div');
        div.id = 'flashMsg';
        div.style.cssText = 'background:#064e3b;border:1px solid #059669;color:#6ee7b7;border-radius:.75rem;padding:1rem 1.5rem;margin-bottom:1.5rem;display:flex;align-items:center;gap:.75rem;transition:opacity .3s';
        div.innerHTML = `<span>${msg}</span><button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;color:#6ee7b7;cursor:pointer;font-size:1.2rem">×</button>`;

        // Insérer en haut du content
        const content = document.querySelector('.card').parentElement;
        content.insertBefore(div, content.firstChild);

        // Scroll vers le haut
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    document.querySelectorAll('.cand-check').forEach(c => {
        c.addEventListener('change', updateCount);
    });

    updateCount();
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/admin/matching/resultats.blade.php ENDPATH**/ ?>