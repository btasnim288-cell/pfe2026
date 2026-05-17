{{-- resources/views/employeur/offres/create.blade.php --}}
@extends('employeur.layouts.app')
@section('title', 'Créer une offre')

@section('content')

    <div class="page-header">
        <div>
            <h2>Nouvelle Offre d'Emploi</h2>
            <p>Trouvez les meilleurs talents pour votre entreprise</p>
        </div>
        <a href="{{ route('employeur.offres.index') }}" class="btn btn-secondary">← Mes offres</a>
    </div>

    <form method="POST" action="{{ route('employeur.offres.store') }}" id="offreForm">
        @csrf

        {{-- ══ SECTION 1 : Informations de base ══ --}}
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">📋 Informations de base</h3>

            <div class="form-group" style="margin-bottom:1rem">
                <label class="form-label">Titre du poste <span class="required">*</span></label>
                <input type="text" name="Titre_Poste"
                       class="form-input @error('Titre_Poste') is-invalid @enderror"
                       value="{{ old('Titre_Poste') }}">
                @error('Titre_Poste')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Ville <span class="required">*</span></label>
                    <input type="text" name="Ville"
                           class="form-input @error('Ville') is-invalid @enderror"
                           value="{{ old('Ville') }}">
                    @error('Ville')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Expérience minimum <span class="required">*</span></label>
                    <select name="Experience_Min" class="form-select @error('Experience_Min') is-invalid @enderror">
                        @foreach([0 => 'Débutant accepté', 1 => '1 an+', 2 => '2 ans+', 3 => '3 ans+', 5 => '5 ans+', 10 => '10 ans+'] as $val => $label)
                            <option value="{{ $val }}" {{ old('Experience_Min', 0) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('Experience_Min')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        {{-- ══ SECTION 2 : Compétences ══ --}}
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">🎯 Compétences requises</h3>

            <div class="form-group">
                <label class="form-label">Compétences techniques <span class="required">*</span></label>
                <input type="text" id="skillInput" class="form-input"
                       >
                <div class="tags-box" id="tagsBox" style="margin-top:.5rem"></div>
                <div id="hiddenInputs"></div>
               
                @error('Competences_Requises')
                    <span class="invalid-feedback" style="display:block">{{ $message }}</span>
                @enderror
                @if(old('Competences_Requises'))
                    <script>window._oldSkills = @json(old('Competences_Requises'));</script>
                @endif
            </div>
        </div>

        {{-- ══ SECTION 3 : Conditions salariales ══ --}}
        <div class="card" style="margin-bottom:1.25rem">
            <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin-bottom:1.25rem">💰 Conditions salariales</h3>

            <div class="form-group">
                <label class="form-label">
                    Salaire estimé (DT/mois)
                    <span class="text-gray text-xs">— optionnel</span>
                </label>
                <input type="number" name="Salaire_Estime"
                       class="form-input @error('Salaire_Estime') is-invalid @enderror"
                       value="{{ old('Salaire_Estime') }}"
                       min="0"
                       style="max-width:300px">
                @error('Salaire_Estime')<span class="invalid-feedback">{{ $message }}</span>@enderror
            </div>
        </div>

        {{-- ══ BOUTONS ══ --}}
        <div style="display:flex;justify-content:flex-end;gap:.75rem">
            <a href="{{ route('employeur.offres.index') }}" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-gradient">🚀 Publier l'offre</button>
        </div>

    </form>

@endsection

@push('scripts')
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
@endpush
