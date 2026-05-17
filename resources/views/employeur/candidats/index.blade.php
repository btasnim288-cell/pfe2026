{{-- resources/views/employeur/candidats/index.blade.php --}}
@extends('employeur.layouts.app')
@section('title', 'Candidats Matchés')

@section('content')

    {{-- ══ HEADER ══ --}}
    <div class="page-header">
        <div>
            @if($offreActive)
                <h2>Candidats pour : {{ $offreActive->Titre_Poste }}</h2>
                <p>{{ $candidats->count() }} candidat(s) matchés · Score moyen : {{ $stats['moy'] }}%</p>
            @else
                <h2>👥 Candidats Matchés</h2>
                <p>{{ $candidats->count() }} candidat(s) · triés par score décroissant</p>
            @endif
        </div>
        <form method="GET" action="{{ route('employeur.candidats.index') }}" style="display:flex;gap:.5rem;align-items:center">
            @if(request('offre_id'))
                <input type="hidden" name="offre_id" value="{{ request('offre_id') }}">
            @endif
          
            
        </form>
    </div>

    {{-- ══ STATISTIQUES (déplacées en haut) ══ --}}
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem">
        <div style="background:#f0f9ff;border-radius:.75rem;padding:1.25rem;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:2rem;font-weight:700;color:#1d4ed8">{{ $stats['total'] }}</div>
            <div style="font-size:.85rem;color:#6b7280;margin-top:.25rem">👥 Total candidats</div>
        </div>
        <div style="background:#fefce8;border-radius:.75rem;padding:1.25rem;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:2rem;font-weight:700;color:#ca8a04">{{ $stats['en_attente'] }}</div>
            <div style="font-size:.85rem;color:#6b7280;margin-top:.25rem">⏳ En attente</div>
        </div>
        <div style="background:#f0fdf4;border-radius:.75rem;padding:1.25rem;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:2rem;font-weight:700;color:#16a34a">{{ $stats['acceptes'] }}</div>
            <div style="font-size:.85rem;color:#6b7280;margin-top:.25rem">✅ Acceptés</div>
        </div>
        <div style="background:#fff7f7;border-radius:.75rem;padding:1.25rem;text-align:center;box-shadow:0 2px 8px rgba(0,0,0,.06)">
            <div style="font-size:2rem;font-weight:700;color:#dc2626">{{ $stats['refuses'] }}</div>
            <div style="font-size:.85rem;color:#6b7280;margin-top:.25rem">❌ Refusés</div>
        </div>
    </div>

    {{-- ══ FILTRES ══ --}}
    <form method="GET" action="{{ route('employeur.candidats.index') }}" class="filters-bar">
        <div>
            <label>Offre d'emploi</label><br>
            <select name="offre_id" class="filter-select" onchange="this.form.submit()">
                <option value="">Toutes les offres</option>
                @foreach($offres as $offre)
                    <option value="{{ $offre->ID }}" {{ request('offre_id') == $offre->ID ? 'selected' : '' }}>
                        {{ $offre->Titre_Poste }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Niveau de score</label><br>
            <select name="score" class="filter-select" onchange="this.form.submit()">
                <option value="">Tous les niveaux</option>
                <option value="high" {{ request('score')=='high' ? 'selected' : '' }}>🌟 Excellent (≥ 80)</option>
                <option value="mid"  {{ request('score')=='mid'  ? 'selected' : '' }}>⭐ Bon (60–79)</option>
                <option value="low"  {{ request('score')=='low'  ? 'selected' : '' }}>Score &lt; 60</option>
            </select>
        </div>
        <div>
            <label>Ville</label><br>
            <select name="ville" class="filter-select" onchange="this.form.submit()">
                <option value="">Toutes les villes</option>
                @foreach($villes as $v)
                    <option value="{{ $v }}" {{ request('ville')==$v ? 'selected' : '' }}>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label>Compétence</label><br>
            <input type="text" name="competence" class="filter-input"
                   placeholder="Ex: PHP, Laravel..."
                   value="{{ request('competence') }}">
        </div>
        <div style="display:flex;align-items:flex-end;gap:.5rem">
            <button type="submit" class="btn btn-primary btn-sm">🔍 Filtrer</button>
            <a href="{{ route('employeur.candidats.index') }}" class="btn btn-secondary btn-sm">↺ Reset</a>
        </div>
    </form>

    {{-- ══ LISTE ══ --}}
    @if($candidats->isEmpty())
        <div class="card">
            <div class="empty">
                <div class="ico">🔍</div>
                <h3>Aucun candidat trouvé</h3>
                <p>Modifiez les filtres de recherche.</p>
            </div>
        </div>
    @else
        @foreach($candidats as $candidat)
        @php
            $cand   = $candidatures->get($candidat->ID);
            $statut = $cand?->statut;

            $scoreVal   = (int)($cand?->score ?? $candidat->Score_CV ?? 0);
            $scoreClass = $scoreVal >= 80 ? 'high' : ($scoreVal >= 60 ? 'mid' : 'low');

            $borderColor = match($scoreClass) {
                'high' => '#86efac',
                'mid'  => '#fde047',
                default => '#fca5a5',
            };
            $bgCard = $statut === 'accepte' ? '#f0fdf4' : ($statut === 'refuse' ? '#fff7f7' : '#fff');

            $nom = trim(($candidat->Prenom ?? '') . ' ' . ($candidat->Nom ?? ''));
            if (!$nom) $nom = $candidat->nom_complet ?? $candidat->Email ?? 'Candidat #'.$candidat->ID;

            $parts     = explode(' ', $nom);
            $initiales = strtoupper(substr($parts[0] ?? '?', 0, 1) . substr($parts[1] ?? '', 0, 1));

            $avatarColors = ['av-green','av-blue','av-purple','av-orange','av-pink'];
            $avatarColor  = $avatarColors[$candidat->ID % count($avatarColors)];

            $offreIdForm = request('offre_id', $offres->first()?->ID ?? 0);

            $comps = is_array($candidat->competences_array ?? null)
                ? $candidat->competences_array
                : array_filter(array_map('trim', explode(',', $candidat->Competences ?? '')));
        @endphp

        <div style="background:{{ $bgCard }};border:2px solid {{ $borderColor }};border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1rem;box-shadow:0 4px 12px rgba(0,0,0,.07);">
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:1.5rem">

                {{-- ══ GAUCHE ══ --}}
                <div style="display:flex;gap:1rem;flex:1;align-items:flex-start">
                    <div class="cand-avatar {{ $avatarColor }}" style="flex-shrink:0">{{ $initiales }}</div>
                    <div style="flex:1">

                        <div style="display:flex;align-items:center;gap:.65rem;flex-wrap:wrap;margin-bottom:.3rem">
                            <h3 style="font-size:1.05rem;font-weight:700;color:#111827;margin:0">{{ $nom }}</h3>

                            <span style="background:{{ $scoreClass=='high' ? '#d1fae5' : ($scoreClass=='mid' ? '#fef9c3' : '#fee2e2') }};color:{{ $scoreClass=='high' ? '#065f46' : ($scoreClass=='mid' ? '#713f12' : '#991b1b') }};padding:.2rem .7rem;border-radius:9999px;font-size:.82rem;font-weight:700;">
                                Score : {{ $scoreVal }}%
                            </span>

                            @if($statut === 'accepte')
                                <span style="background:#16a34a;color:#fff;padding:.2rem .75rem;border-radius:9999px;font-size:.8rem;font-weight:700">✓ ACCEPTÉ</span>
                            @elseif($statut === 'refuse')
                                <span style="background:#ef4444;color:#fff;padding:.2rem .75rem;border-radius:9999px;font-size:.8rem;font-weight:700">✗ REFUSÉ</span>
                            @endif

                            @if(($statut === 'accepte' || $statut === 'refuse') && $cand?->date_statut)
                                <span style="margin-left:auto;font-size:.8rem;font-weight:600;color:{{ $statut==='accepte' ? '#16a34a' : '#ef4444' }}">
                                    {{ $statut==='accepte' ? 'Accepté' : 'Refusé' }} le {{ \Carbon\Carbon::parse($cand->date_statut)->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>

                        <p style="font-size:.85rem;color:#4b5563;margin:.2rem 0 .5rem">
                            {{ $candidat->Experience_Annees ?? 0 }} an(s) d'expérience
                            @if($candidat->Niveau_Etude ?? null) · {{ $candidat->Niveau_Etude }} @endif
                            @if($candidat->Ville ?? null) · {{ $candidat->Ville }} @endif
                        </p>

                        @if(!empty($comps))
                        <div style="display:flex;flex-wrap:wrap;gap:.3rem;margin-bottom:.5rem">
                            @foreach($comps as $comp)
                                <span style="background:#dbeafe;color:#1e40af;padding:.15rem .55rem;border-radius:.25rem;font-size:.75rem;font-weight:500">{{ $comp }}</span>
                            @endforeach
                        </div>
                        @endif

                        <div style="display:flex;flex-wrap:wrap;gap:.75rem;font-size:.78rem">
                            <span style="color:{{ ($candidat->Experience_Annees ?? 0) >= 3 ? '#16a34a' : '#f59e0b' }}">
                                {{ ($candidat->Experience_Annees ?? 0) >= 3 ? '✅' : '⚠️' }} Expérience : {{ $candidat->Experience_Annees ?? 0 }} ans
                            </span>
                            @if($candidat->Niveau_Etude ?? null)
                                <span style="color:#16a34a">✅ Formation : {{ $candidat->Niveau_Etude }}</span>
                            @endif
                            @if($candidat->Ville ?? null)
                                <span style="color:#16a34a">✅ Localisation : {{ $candidat->Ville }}</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- ══ DROITE : boutons ══ --}}
                <div style="display:flex;flex-direction:column;gap:.5rem;flex-shrink:0;min-width:140px">

                    <form method="POST" action="{{ route('employeur.candidats.accepter', $candidat->ID) }}">
                        @csrf
                        <input type="hidden" name="offre_id" value="{{ $offreIdForm }}">
                        <button type="submit" style="
                            width:100%;padding:.6rem;border-radius:.5rem;border:none;cursor:pointer;
                            font-weight:600;font-size:.85rem;display:flex;align-items:center;justify-content:center;gap:.35rem;
                            {{ $statut === 'accepte' ? 'background:#bbf7d0;color:#15803d;opacity:.7;cursor:default;' : 'background:#16a34a;color:#fff;' }}"
                            {{ $statut === 'accepte' ? 'disabled' : '' }}>
                            ✓ Accepter
                        </button>
                    </form>

   <a href="{{ $candidat->cv_path ? asset('storage/'.$candidat->cv_path) : '#' }}"
   target="_blank"
   onclick="{{ !$candidat->cv_path ? 'alert(\'Aucun CV disponible\'); return false;' : '' }}"
   style="width:100%;padding:.6rem;border-radius:.5rem;background:#f3f4f6;color:#374151;border:1px solid #d1d5db;font-weight:600;font-size:.85rem;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:.35rem;box-sizing:border-box;">
    📄 Voir CV
</a>
                    <form method="POST" action="{{ route('employeur.candidats.refuser', $candidat->ID) }}">
                        @csrf
                        <input type="hidden" name="offre_id" value="{{ $offreIdForm }}">
                        <button type="submit" style="
                            width:100%;padding:.6rem;border-radius:.5rem;border:none;cursor:pointer;
                            font-weight:600;font-size:.85rem;display:flex;align-items:center;justify-content:center;gap:.35rem;
                            {{ $statut === 'refuse' ? 'background:#fecaca;color:#ef4444;opacity:.7;cursor:default;' : 'background:#fee2e2;color:#b91c1c;' }}"
                            {{ $statut === 'refuse' ? 'disabled' : '' }}>
                            ✗ Refuser
                        </button>
                    </form>

                </div>

            </div>
        </div>
        @endforeach
    @endif

@endsection
