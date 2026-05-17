

<?php $__env->startSection('title', 'Modifier l\'offre'); ?>

<?php $__env->startPush('styles'); ?>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    body { font-family: 'Inter', sans-serif; background: #f0f4f8; min-height: 100vh; }

    /* ── HEADER ── */
    .page-header {
        background: white;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 40px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .page-header h2 {
        font-size: 24px;
        font-weight: 800;
        color: #1f2937;
        margin-bottom: 4px;
    }
    .page-header p {
        font-size: 14px;
        color: #6b7280;
    }
    .btn-back {
        padding: 10px 20px;
        background: #f3f4f6;
        color: #374151;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-back:hover { background: #e5e7eb; }

    /* ── MAIN ── */
    .main-wrapper {
        max-width: 860px;
        margin: 40px auto;
        padding: 0 20px 60px;
    }

    /* ── SECTION CARD ── */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 32px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        border: 1px solid #e5e7eb;
        margin-bottom: 24px;
    }
    .section-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 24px;
        padding-bottom: 14px;
        border-bottom: 2px solid #dbeafe;
    }

    /* ── FORM ── */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .form-full { grid-column: 1 / -1; }
    .form-group { display: flex; flex-direction: column; }
    .form-label {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }
    .required { color: #ef4444; }
    .text-gray { color: #9ca3af; }
    .text-xs { font-size: 12px; }

    .form-input, .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 15px;
        background: #f9fafb;
        color: #1f2937;
        font-family: inherit;
        transition: all 0.2s;
    }
    .form-input:focus, .form-select:focus {
        outline: none;
        border-color: #1d56a5;
        background: white;
        box-shadow: 0 0 0 4px rgba(29,86,165,0.08);
    }
    .form-input.is-invalid, .form-select.is-invalid { border-color: #ef4444; }
    .invalid-feedback { color: #ef4444; font-size: 12px; margin-top: 5px; }
    .form-hint { font-size: 12px; color: #9ca3af; margin-top: 6px; margin-bottom: 10px; }

    /* ── TAGS ── */
    .tags-box {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        min-height: 36px;
        margin-top: 10px;
    }
    .tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: #dbeafe;
        border: 1px solid #c5d8f0;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 600;
        color: #1a3a6b;
    }
    .tag-rm {
        background: none;
        border: none;
        cursor: pointer;
        color: #ef4444;
        font-size: 16px;
        line-height: 1;
        padding: 0;
        font-weight: 700;
    }
    .tag-rm:hover { color: #dc2626; }

    /* ── FOOTER ACTIONS ── */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 8px;
    }
    .btn-cancel {
        padding: 13px 28px;
        background: white;
        color: #374151;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-cancel:hover { background: #f3f4f6; }
    .btn-save {
        padding: 13px 28px;
        background: linear-gradient(135deg, #2374c8, #1d56a5, #1a3a6b);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(29,86,165,0.25);
    }
    .btn-save:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(29,86,165,0.35);
    }

    /* ── ALERT ERRORS ── */
    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 14px 18px;
        border-radius: 10px;
        margin-bottom: 24px;
        font-size: 14px;
    }

    @media (max-width: 640px) {
        .form-grid { grid-template-columns: 1fr; }
        .page-header { padding: 16px 20px; }
        .main-wrapper { padding: 0 12px 40px; }
        .section-card { padding: 20px; }
        .form-actions { flex-direction: column; }
        .btn-cancel, .btn-save { width: 100%; text-align: center; }
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<?php
    $currentSkills = array_values(
        array_filter(array_map('trim', explode(',', $offre->Competences_Requises ?? '')))
    );
?>


<div class="page-header">
    <div>
        <h2>✏️ Modifier l'offre</h2>
        <p><?php echo e($offre->Titre_Poste); ?></p>
    </div>
    <a href="<?php echo e(route('employeur.offres.index')); ?>" class="btn-back">← Mes offres</a>
</div>

<div class="main-wrapper">

    
    <?php if($errors->any()): ?>
    <div class="alert-error">
        <strong>Veuillez corriger les erreurs :</strong>
        <ul style="margin-top:6px; padding-left:18px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($err); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('employeur.offres.update', $offre->ID)); ?>" id="editForm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        
        <div class="section-card">
            <h3>📋 Informations de base</h3>
            <div class="form-grid">

                <div class="form-group form-full">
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
                           value="<?php echo e(old('Titre_Poste', $offre->Titre_Poste)); ?>"
                           placeholder="Ex: Développeur Full Stack">
                    <?php $__errorArgs = ['Titre_Poste'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="invalid-feedback"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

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
                           value="<?php echo e(old('Ville', $offre->Ville)); ?>"
                           placeholder="Ex: Tunis, Sfax, Sousse...">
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
                    <select name="Experience_Min"
                            class="form-select <?php $__errorArgs = ['Experience_Min'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
                        <?php $__currentLoopData = [0 => 'Débutant accepté', 1 => '1 an+', 2 => '2 ans+', 3 => '3 ans+', 5 => '5 ans+', 10 => '10 ans+']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($val); ?>"
                                <?php echo e(old('Experience_Min', $offre->Experience_Min) == $val ? 'selected' : ''); ?>>
                                <?php echo e($label); ?>

                            </option>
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

        
        <div class="section-card">
            <h3>🎯 Compétences requises</h3>
            <div class="form-group">
                <label class="form-label">Compétences techniques <span class="required">*</span></label>
                <input type="text" id="skillInput" class="form-input"
                       placeholder="Tapez une compétence et appuyez sur Entrée ou virgule...">
                <p class="form-hint">Exemples : PHP, Laravel, React, SQL, Python...</p>
                <div class="tags-box" id="tagsBox"></div>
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
            </div>
        </div>

        
        <div class="section-card">
            <h3>💰 Conditions salariales</h3>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">
                        Salaire estimé (DT/mois)
                        <span class="text-gray text-xs">— optionnel</span>
                    </label>
                    <input type="number" name="Salaire_Estime"
                           class="form-input"
                           value="<?php echo e(old('Salaire_Estime', $offre->Salaire_Estime)); ?>"
                           placeholder="Ex: 2500"
                           min="0">
                </div>
            </div>
        </div>

        
        <div class="form-actions">
            <a href="<?php echo e(route('employeur.offres.index')); ?>" class="btn-cancel">Annuler</a>
            <button type="submit" class="btn-save">💾 Enregistrer les modifications</button>
        </div>

    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const skillInput   = document.getElementById('skillInput');
    const tagsBox      = document.getElementById('tagsBox');
    const hiddenInputs = document.getElementById('hiddenInputs');
    let skills = <?php echo json_encode($currentSkills, 15, 512) ?>;

    function addSkill(val) {
        val = val.trim().replace(/,+$/, '');
        if (!val || skills.includes(val)) return;
        skills.push(val); render(); skillInput.value = '';
    }
    function removeSkill(i) { skills.splice(i, 1); render(); }
    function render() {
        tagsBox.innerHTML = skills.map((s, i) =>
            `<span class="tag">${s}<button type="button" class="tag-rm" onclick="removeSkill(${i})">×</button></span>`
        ).join('');
        hiddenInputs.innerHTML = skills.map(s =>
            `<input type="hidden" name="Competences_Requises[]" value="${s}">`
        ).join('');
    }
    skillInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); addSkill(this.value); }
        if (e.key === 'Backspace' && !this.value && skills.length) { skills.pop(); render(); }
    });
    render();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.auth', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\wamp64\www\bi\resources\views/employeur/offres/edit.blade.php ENDPATH**/ ?>