{{-- resources/views/employeur/dashboard/index.blade.php --}}
@extends('employeur.layouts.app')
@section('title', 'Dashboard')

@section('content')

    {{-- ══ PAGE HEADER ══ --}}
    <div class="page-header">
        <div>
            <h2>👋 Bienvenue, {{ $employeur->Entreprise }}</h2>
            <p>Dashboard Entreprise · {{ $employeur->Ville }} · {{ $employeur->Secteur }}</p>
        </div>
    </div>

    {{-- ══ NOTIFICATIONS ══ --}}
    @if(isset($notifications) && $notifications->count() > 0)
    <div style="background:#fff3cd;border:2px solid #e8720c;border-radius:.75rem;padding:1.25rem;margin-bottom:1.5rem">
        <h4 style="color:#92400e;margin-bottom:.75rem;font-size:1rem">
            🔔 {{ $notifications->count() }} nouvelle(s) notification(s)
        </h4>
        @foreach($notifications as $notif)
        <div style="display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid #fcd34d">
            <div>
                <span style="color:#92400e;font-size:.9rem">{{ $notif->message }}</span>
                <span style="color:#b45309;font-size:.75rem;margin-left:.5rem">
                    · {{ $notif->created_at->diffForHumans() }}
                </span>
            </div>
            <a href="{{ route('employeur.candidats.index') }}?offre_id={{ $notif->offre_id }}"
               class="btn btn-primary btn-sm" style="margin-left:1rem">
                Voir les candidats →
            </a>
        </div>
        @endforeach
        <form method="POST" action="{{ route('employeur.notifications.lire') }}" style="margin-top:.75rem">
            @csrf
            <button type="submit" style="background:none;border:none;color:#b45309;font-size:.8rem;cursor:pointer;text-decoration:underline">
                ✓ Tout marquer comme lu
            </button>
        </form>
    </div>
    @endif

    {{-- ══ STATS ══ --}}
    <div class="stats-grid">
        <div class="stat-card blue">
            <div class="stat-num">{{ $stats['offres_actives'] }}</div>
            <div class="stat-label">📢 Offres actives</div>
        </div>
        <div class="stat-card blue-mid">
            <div class="stat-num">{{ $stats['candidats_matches'] }}</div>
            <div class="stat-label">🤝 Candidats matchés</div>
        </div>
        <div class="stat-card blue-light">
            <div class="stat-num">{{ $stats['en_attente'] }}</div>
            <div class="stat-label">⏳ En attente</div>
        </div>
        <div class="stat-card orange">
            <div class="stat-num">{{ $stats['acceptes'] }}</div>
            <div class="stat-label">✅ Acceptés</div>
        </div>
    </div>

    {{-- ══ ACTIONS RAPIDES ══ --}}
    <div class="card">
        <div class="quick-grid">
            <a href="{{ route('employeur.offres.create') }}" class="quick-card">
                <div class="quick-icon indigo">✏️</div>
                <h4>Créer une offre d'emploi</h4>
                <p>Publiez une nouvelle offre en quelques minutes</p>
            </a>
            <a href="{{ route('employeur.offres.index') }}" class="quick-card">
                <div class="quick-icon blue">📋</div>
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

    {{-- ══ OFFRES RÉCENTES ══ --}}
    <div class="card">
        <div class="flex items-center justify-between" style="margin-bottom:1rem">
            <h3 style="margin-bottom:0">📌 Offres récentes</h3>
            <a href="{{ route('employeur.offres.index') }}" class="lnk text-sm">Voir toutes →</a>
        </div>

        @if($offresRecentes->isEmpty())
            <div class="empty">
                <div class="ico">📭</div>
                <h3>Aucune offre publiée</h3>
                <p><a href="{{ route('employeur.offres.create') }}" class="lnk">Créez votre première offre →</a></p>
            </div>
        @else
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
                            <td style="font-weight:600">{{ $offre->Titre_Poste }}</td>
                            <td>📍 {{ $offre->Ville }}</td>
                            <td>
                                @if($offre->Experience_Min == 0)
                                    Débutant accepté
                                @else
                                    {{ $offre->Experience_Min }} an(s)+
                                @endif
                            </td>
                            <td>
                                @if($offre->Salaire_Estime)
                                    {{ number_format($offre->Salaire_Estime, 0, ',', ' ') }} DT/mois
                                @else
                                    <span class="text-gray">—</span>
                                @endif
                            </td>
                            <td>
                                @php $nb = \App\Models\Candidature::where('offre_id', $offre->ID)->count(); @endphp
                                @if($nb > 0)
                                    <span class="badge badge-blue">{{ $nb }} candidat(s)</span>
                                @else
                                    <span class="text-gray text-sm">Aucun</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('employeur.offres.edit', $offre->ID) }}"
                                       class="btn btn-secondary btn-sm">✏️</a>
                                    <a href="{{ route('employeur.candidats.index') }}?offre_id={{ $offre->ID }}"
                                       class="btn btn-primary btn-sm">👥</a>
                                    {{-- ✅ Archiver à la place de Supprimer --}}
                                    <form method="POST"
                                          action="{{ route('employeur.offres.archiver', $offre->ID) }}"
                                          onsubmit="return confirm('Archiver cette offre ?')">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm"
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
        @endif
    </div>

@endsection
