{{-- resources/views/admin/matching/index.blade.php --}}
@extends('admin.layouts.app')
@section('title', 'Matching CV')
@section('subtitle', 'Sélectionnez une offre pour lancer le scoring automatique')

@section('content')

{{-- Tom Select CSS --}}
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet">
<style>
.ts-control {
    border-radius: .5rem !important;
    border: 1px solid #d1d5db !important;
    padding: .5rem !important;
    font-size: .85rem !important;
}
.ts-dropdown { border-radius: .5rem !important; font-size: .85rem !important; }
.ts-dropdown .option:hover { background: #dcfce7 !important; color: #14532d !important; }
.ts-dropdown .option.selected { background: #16a34a !important; color: #fff !important; }
</style>

<div style="display:grid;grid-template-columns:380px 1fr;gap:1.5rem;align-items:start">

    <div>
        <div class="card">
            <h3>🎯 Lancer le Matching</h3>
            <p style="font-size:.82rem;color:#6b7280;margin-bottom:1.25rem">
                Sélectionnez une offre — l'algorithme calcule automatiquement le score de compatibilité de chaque candidat.
            </p>

            <form method="POST" action="{{ route('admin.matching.lancer') }}" id="matchForm">
                @csrf
                <div style="margin-bottom:1.25rem">
                    <label class="form-label">📋 Offre d'emploi</label>
                    <select name="offre_id" id="offreSelect" required>
                        <option value="">— Choisir une offre —</option>
                      @foreach($toutesOffres as $offre)
    <option value="{{ $offre->ID }}"
        data-titre="{{ $offre->Titre_Poste }}"
        data-entreprise="{{ $offre->employeur->Entreprise ?? '' }}"
        data-ville="{{ $offre->Ville }}"
        data-exp="{{ $offre->Experience_Min }}"
        data-comp="{{ $offre->Competences_Requises }}"
        {{ request('offre_id') == $offre->ID ? 'selected' : '' }}>
        {{ $offre->Titre_Poste }} — {{ $offre->employeur->Entreprise ?? 'N/A' }}
    </option>
@endforeach
                    </select>
                </div>

                <div id="offreInfo" style="display:none;background:#f0fdf4;border-radius:.5rem;padding:1rem;margin-bottom:1.25rem;border:1px solid #bbf7d0">
                    <div style="font-size:.95rem;font-weight:700;color:#14532d;margin-bottom:.5rem" id="infoTitre"></div>
                    <div style="font-size:.78rem;color:#6b7280" id="infoEntreprise"></div>
                    <div style="font-size:.78rem;color:#6b7280;margin-top:.25rem" id="infoDetails"></div>
                    <div style="margin-top:.6rem" id="infoComps"></div>
                </div>

                <button type="submit" class="btn btn-primary btn-full" style="padding:.8rem">
                    ⚡ Calculer les scores
                </button>
            </form>
        </div>

        <div class="card">
            <h3>📐 Algorithme de scoring</h3>
            <div style="font-size:.82rem;color:#374151;line-height:1.7">
                <div style="display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid #bbf7d0">
                    <span>🎯 Compétences correspondantes</span>
                    <span style="color:#16a34a;font-weight:700">50 pts</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid #bbf7d0">
                    <span>💼 Expérience minimum</span>
                    <span style="color:#16a34a;font-weight:700">30 pts</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.4rem 0;border-bottom:1px solid #bbf7d0">
                    <span>📍 Ville correspondante</span>
                    <span style="color:#16a34a;font-weight:700">10 pts</span>
                </div>
                <div style="display:flex;justify-content:space-between;padding:.4rem 0">
                    <span>🎓 Niveau d'études</span>
                    <span style="color:#16a34a;font-weight:700">10 pts</span>
                </div>
                <div style="margin-top:.75rem;padding:.6rem;background:#dcfce7;border-radius:.4rem;color:#166534;font-size:.75rem;border:1px solid #bbf7d0">
                    Score ≥ 80% → Excellent &nbsp;·&nbsp; 60-79% → Bon &nbsp;·&nbsp; &lt;60% → Faible
                </div>
            </div>
        </div>
    </div>

    {{-- ── Panneau droit ── --}}
    <div class="card">
        <h3>📋 Toutes les offres ({{ $offres->total() }})</h3>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Poste</th>
                        <th>Entreprise</th>
                        <th>Ville</th>
                        <th>Exp. min</th>
                        <th>Compétences</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($offres as $offre)
                    <tr>
                        <td style="font-weight:600;color:#14532d">{{ $offre->Titre_Poste }}</td>
                        <td><span class="badge badge-green">{{ $offre->employeur->Entreprise ?? '—' }}</span></td>
                        <td>📍 {{ $offre->Ville }}</td>
                        <td>{{ $offre->Experience_Min }} an(s)+</td>
                        <td style="max-width:200px">
                            @foreach(array_slice(explode(',', $offre->Competences_Requises ?? ''), 0, 3) as $comp)
                                <span style="background:#166534;color:#ffffff;padding:.1rem .4rem;border-radius:.25rem;font-size:.7rem;margin:.1rem .1rem 0 0;display:inline-block">
                                    {{ trim($comp) }}
                                </span>
                            @endforeach
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.matching.lancer') }}" style="display:inline">
                                @csrf
                                <input type="hidden" name="offre_id" value="{{ $offre->ID }}">
                                <button type="submit" class="btn btn-primary btn-sm">⚡ Matcher</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#6b7280;padding:2rem">Aucune offre disponible</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($offres->hasPages())
        <div class="pagination-wrap">
            <span class="pagination-info">
                Affichage {{ $offres->firstItem() }}–{{ $offres->lastItem() }} sur {{ $offres->total() }} offres
            </span>
            <div class="pagination-btns">
                @if($offres->onFirstPage())
                    <span class="pg-btn disabled">‹</span>
                @else
                    <a class="pg-btn" href="{{ $offres->previousPageUrl() }}">‹</a>
                @endif

                @php
                    $current = $offres->currentPage();
                    $last    = $offres->lastPage();
                    $start   = max(1, $current - 2);
                    $end     = min($last, $current + 2);
                @endphp

                @if($start > 1)
                    <a class="pg-btn" href="{{ $offres->url(1) }}">1</a>
                    @if($start > 2)<span class="pg-btn disabled">…</span>@endif
                @endif

                @for($p = $start; $p <= $end; $p++)
                    <a class="pg-btn {{ $p == $current ? 'active' : '' }}" href="{{ $offres->url($p) }}">{{ $p }}</a>
                @endfor

                @if($end < $last)
                    @if($end < $last - 1)<span class="pg-btn disabled">…</span>@endif
                    <a class="pg-btn" href="{{ $offres->url($last) }}">{{ $last }}</a>
                @endif

                @if($offres->hasMorePages())
                    <a class="pg-btn" href="{{ $offres->nextPageUrl() }}">›</a>
                @else
                    <span class="pg-btn disabled">›</span>
                @endif
            </div>
        </div>
        @endif
    </div>

</div>

{{-- Tom Select JS --}}
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tomSelect = new TomSelect('#offreSelect', {
        placeholder: '— Choisir une offre —',
        searchField: ['text'],
        maxOptions: 200,
        onChange(value) {
            const box = document.getElementById('offreInfo');
            if (!value) { box.style.display = 'none'; return; }

            const opt = document.querySelector(`#offreSelect option[value="${value}"]`);
            if (!opt) return;

            document.getElementById('infoTitre').textContent      = opt.dataset.titre;
            document.getElementById('infoEntreprise').textContent = '🏢 ' + opt.dataset.entreprise;
            document.getElementById('infoDetails').textContent    = '📍 ' + opt.dataset.ville + '  ·  💼 ' + opt.dataset.exp + ' an(s) min';

            const comps = (opt.dataset.comp || '').split(',').filter(c => c.trim());
            document.getElementById('infoComps').innerHTML = comps.map(c =>
                `<span style="background:#166534;color:#ffffff;padding:.15rem .5rem;border-radius:.25rem;font-size:.72rem;display:inline-block;margin:.1rem">${c.trim()}</span>`
            ).join('');

            box.style.display = 'block';
        }
    });

    // Afficher aperçu si offre déjà sélectionnée
    const val = document.getElementById('offreSelect').value;
    if (val) tomSelect.trigger('change', val);
});
</script>

@endsection