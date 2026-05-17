@extends('layouts.app')

@section('content')
<div class="app-wrap">

    {{-- ══ SIDEBAR ══ --}}
    <aside class="sidebar">
        <div class="sidebar-brand">
            <h1>🎯 CVMatch</h1>
          
        </div>

        <nav class="nav-list">
            <a href="{{ route('employeur.dashboard') }}" class="nav-item active">🏠 Dashboard</a>
            <a href="{{ route('employeur.offres.index') }}" class="nav-item">📋 Mes offres</a>
            <a href="{{ route('employeur.candidats.index') }}" class="nav-item">👥 Candidats</a>
          
        </nav>

    </aside>

    {{-- ══ MAIN ══ --}}
    <main class="main">

        {{-- Alertes flash --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        {{-- Page Header --}}
        <div class="page-header">
            <div>
                <h2>👋 Bienvenue, {{ $employeur->nom ?? $employeur->name }}</h2>
                <p>Dashboard Entreprise
                    @if($employeur->ville) · {{ $employeur->ville }} @endif
                    @if($employeur->secteur) · {{ $employeur->secteur }} @endif
                </p>
            </div>
            <form method="POST" action="{{ route('employeur.logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm">Déconnexion</button>
            </form>
        </div>

        {{-- Stats Grid --}}
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-num">{{ $stats['offres_actives'] }}</div>
                <div class="stat-label">📢 Offres actives</div>
            </div>
            <div class="stat-card green">
                <div class="stat-num">{{ $stats['candidats_matches'] }}</div>
                <div class="stat-label">🤝 Candidats matchés</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-num">{{ $stats['en_attente'] }}</div>
                <div class="stat-label">⏳ En attente</div>
            </div>
            <div class="stat-card orange">
                <div class="stat-num">{{ $stats['acceptes'] }}</div>
                <div class="stat-label">✅ Acceptés</div>
            </div>
        </div>

        {{-- Actions rapides --}}
        <div class="card">
            <h3>⚡ Actions rapides</h3>
            <div class="quick-grid">
                <a href="{{ route('employeur.offres.create') }}" class="quick-card">
                    <div class="quick-icon indigo">✏️</div>
                    <h4>Créer une offre d'emploi</h4>
                    <p>Publiez une nouvelle offre en quelques minutes</p>
                </a>
                <a href="{{ route('employeur.offres.index') }}" class="quick-card">
                    <div class="quick-icon emerald">📋</div>
                    <h4>Voir mes offres</h4>
                    <p>Gérez toutes vos offres publiées</p>
                </a>
                <a href="{{ route('employeur.candidats.index') }}" class="quick-card">
                    <div class="quick-icon sky">👥</div>
                    <h4>Voir les candidats</h4>
                    <p>Consultez tous les profils disponibles</p>
                </a>
            </div>
        </div>

        {{-- Offres récentes --}}
        <div class="card">
            <div class="flex items-center justify-between" style="margin-bottom:1rem">
                <h3 style="margin-bottom:0">📌 Offres récentes</h3>
                <a href="{{ route('employeur.offres.index') }}" class="lnk">Voir toutes →</a>
            </div>

            @if($offresRecentes->isNotEmpty())
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Poste</th>
                                <th>Ville</th>
                                <th>Expérience min.</th>
                                <th>Salaire estimé</th>
                                <th>Candidats</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($offresRecentes as $offre)
                            <tr>
                                <td><strong>{{ $offre->Titre ?? $offre->titre }}</strong></td>
                                <td>📍 {{ $offre->Ville ?? $offre->ville }}</td>
                                <td>{{ $offre->Experience_Min ?? $offre->experience_min }} an(s)+</td>
                                <td>{{ number_format($offre->Salaire ?? $offre->salaire, 0, ',', ' ') }} DT/mois</td>
                                <td>
                                    <span class="badge badge-green">
                                        {{ $offre->candidats_count ?? Candidat::where('Offre_ID', $offre->ID)->count() }} candidat(s)
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex;gap:.4rem;flex-wrap:wrap;">
                                        <a href="{{ route('employeur.offres.edit', $offre->ID) }}"
                                           class="btn btn-secondary btn-sm">✏️ Modifier</a>
                                        <a href="{{ route('employeur.offres.show', $offre->ID) }}"
                                           class="btn btn-blue btn-sm">👥 Voir</a>
                                        {{-- ✅ Archiver à la place de Supprimer --}}
                                        <form method="POST"
                                              action="{{ route('employeur.offres.archiver', $offre->ID) }}"
                                              onsubmit="return confirm('Archiver cette offre ?')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn btn-sm"
                                                    style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa">
                                                📦
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty">
                    <div class="ico">📭</div>
                    <h3>Aucune offre pour le moment</h3>
                    <p>Créez votre première offre d'emploi pour commencer.</p>
                    <a href="{{ route('employeur.offres.create') }}" class="btn btn-primary" style="margin-top:1rem;">
                        ✏️ Créer une offre
                    </a>
                </div>
            @endif
        </div>

    </main>
</div>
@endsection
