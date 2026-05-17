

<?php $__env->startSection('title', 'Créer une offre'); ?>

<?php $__env->startSection('content'); ?>

    <div class="page-header">
        <div>
            <h2>Nouvelle Offre d'Emploi</h2>
            <p>Trouvez les meilleurs talents pour votre entreprise</p>
        </div>
        <a href="<?php echo e(route('employeur.offres.index')); ?>" class="btn btn-secondary">← Mes offres</a>
    </div>

    <form method="POST" action="<?php echo e(route('employeur.offres.store')); ?>" id="offreForm">
        <?php echo csrf_field(); ?>

        
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">📋 Informations de base</h3>

            <div class="form-group" style="margin-bottom:1rem">
                <label class="form-label">Titre du poste <span class="required">*</span></label>
                <input type="text" name="Titre_Poste"
                       class="form-input <?php $__errorArgs = ['Titre_Poste'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('Titre_Poste')); ?>">
                <?php $__errorArgs = ['Titre_Poste'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Ville <span class="required">*</span></label>
                    <input type="text" name="Ville"
                           class="form-input <?php $__errorArgs = ['Ville'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                           value="<?php echo e(old('Ville')); ?>">
                    <?php $__errorArgs = ['Ville'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label class="form-label">Expérience minimum <span class="required">*</span></label>
                    <select name="Experience_Min" class="form-select <?php $__errorArgs = ['Experience_Min'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__currentLoopData = [0 => 'Débutant accepté', 1 => '1 an+', 2 => '2 ans+', 3 => '3 ans+', 5 => '5 ans+', 10 => '10 ans+']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>" <?php echo e(old('Experience_Min', 0) == $val ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['Experience_Min'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>
        </div>

        
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">🎯 Compétences requises</h3>

            <div class="form-group">
                <label class="form-label">Compétences techniques <span class="required">*</span></label>
                <input type="text" id="skillInput" class="form-input"
                       >
                <div class="tags-box" id="tagsBox" style="margin-top:.5rem"></div>
                <div id="hiddenInputs"></div>
               
                <?php $__errorArgs = ['Competences_Requises'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="invalid-feedback" style="display:block"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <?php if(old('Competences_Requises')): ?>
                    <script>window._oldSkills = <?php echo json_encode(old('Competences_Requises'), 15, 512) ?>;</script>
                <?php endif; ?>
            </div>
        </div>

        
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">💰 Conditions salariales</h3>

            <div class="form-group">
                <label class="form-label">
                    Salaire estimé (DT/mois)
                    <span class="text-gray text-xs">— optionnel</span>
                </label>
                <input type="number" name="Salaire_Estime"
                       class="form-input <?php $__errorArgs = ['Salaire_Estime'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                       value="<?php echo e(old('Salaire_Estime')); ?>"
                       min="0"
                       style="max-width:300px">
                <?php $__errorArgs = ['Salaire_Estime'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>
        </div>

        
        <div style="display:flex;justify-content:flex-end;gap:.75rem">
            <a href="<?php echo e(route('employeur.offres.index')); ?>" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-gradient">🚀 Publier l'offre</button>
        </div>

    </form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const skillInput   = document.getElementById('skillInput');
    const tagsBox      = document.getElementById('tagsBox');
    const hiddenInputs = document.getElementById('hiddenInputs');
    let skills = [];

    function addSkill(val) {
        val = val.trim().replace(/,+$/, '');
        if (!val || skills.includes(val)) return;
        skills.push(val);
        render();
        skillInput.value = '';
    }

    function removeSkill(i) {
        skills.splice(i, 1);
        render();
    }

    function render() {
        tagsBox.innerHTML = skills.map((s, i) =>
            `<span class="tag">${s}<button type="button" class="tag-rm" onclick="removeSkill(${i})">×</button></span>`
        ).join('');
        hiddenInputs.innerHTML = skills.map(s =>
            `<input type="hidden" name="Competences_Requises[]" value="${s}">`
        ).join('');
    }

    skillInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            addSkill(this.value);
        }
        if (e.key === 'Backspace' && !this.value && skills.length) {
            skills.pop(); render();
        }
    });

    if (window._oldSkills && Array.isArray(window._oldSkills)) {
        skills = window._oldSkills;
        render();
    }

    document.getElementById('offreForm').addEventListener('submit', function(e) {
        if (skills.length === 0) {
            e.preventDefault();
            skillInput.style.borderColor = '#ef4444';
            skillInput.focus();
            let err = document.getElementById('skills-err');
            if (!err) {
                err = document.createElement('span');
                err.id = 'skills-err';
                err.className = 'invalid-feedback';
                err.style.display = 'block';
                err.textContent = 'Ajoutez au moins une compétence.';
                tagsBox.after(err);
            }
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('employeur.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/employeur/offres/create.blade.php ENDPATH**/ ?>