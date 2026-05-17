{{-- resources/views/candidat/candidatures/index.blade.php --}}
@extends('candidat.layouts.app')
@section('title', 'Mes Candidatures')

@section('content')

<div style="max-width:900px;margin:0 auto;padding:2rem 1.5rem">

    <h2 style="font-size:1.75rem;font-weight:800;color:#111827;margin-bottom:1.75rem">
        Mes candidatures
    </h2>

    {{-- ── CARTES STATS ── --}}
    @php
        $total     = $candidatures->count();
        $acceptees = $candidatures->where('statut','accepte')->count();
        $enAttente = $candidatures->whereIn('statut',['en_attente','valide_admin'])->count();
    @endphp

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2rem">
        <div style="background:#fff;border-radius:1rem;padding:1.5rem;box-shadow:0 1px 6px rgba(0,0,0,.08);text-align:center">
            <div style="font-size:2.25rem;font-weight:800;color:#6366f1">{{ $total }}</div>
            <div style="font-size:.9rem;color:#6b7280;margin-top:.25rem">Total</div>
        </div>
        <div style="background:#fff;border-radius:1rem;padding:1.5rem;box-shadow:0 1px 6px rgba(0,0,0,.08);text-align:center">
            <div style="font-size:2.25rem;font-weight:800;color:#10b981">{{ $acceptees }}</div>
            <div style="font-size:.9rem;color:#6b7280;margin-top:.25rem">Acceptées</div>
        </div>
        <div style="background:#fff;border-radius:1rem;padding:1.5rem;box-shadow:0 1px 6px rgba(0,0,0,.08);text-align:center">
            <div style="font-size:2.25rem;font-weight:800;color:#f59e0b">{{ $enAttente }}</div>
            <div style="font-size:.9rem;color:#6b7280;margin-top:.25rem">En attente</div>
        </div>
    </div>

    {{-- ── TABLEAU ── --}}
    <div style="background:#fff;border-radius:1rem;box-shadow:0 1px 6px rgba(0,0,0,.08);overflow:hidden">

        @if($candidatures->isEmpty())
            <div style="text-align:center;padding:3rem;color:#9ca3af">
                <div style="font-size:2.5rem;margin-bottom:.75rem">📭</div>
                <p style="font-weight:600">Aucune candidature pour l'instant.</p>
            </div>
        @else
            <table style="width:100%;border-collapse:collapse;font-size:.9rem">
                <thead>
                    <tr style="border-bottom:1px solid #f3f4f6">
                        <th style="text-align:left;padding:.9rem 1.25rem;color:#6b7280;font-weight:600">Poste</th>
                        <th style="text-align:left;padding:.9rem 1.25rem;color:#6b7280;font-weight:600">Entreprise</th>
                        <th style="text-align:left;padding:.9rem 1.25rem;color:#6b7280;font-weight:600">Date</th>
                        <th style="text-align:left;padding:.9rem 1.25rem;color:#6b7280;font-weight:600">Score</th>
                        <th style="text-align:left;padding:.9rem 1.25rem;color:#6b7280;font-weight:600">Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($candidatures as $c)
                    @php
                        $statut = $c->statut;
                        $badgeStyle = match($statut) {
                            'accepte'      => 'background:#d1fae5;color:#065f46',
                            'refuse'       => 'background:#fee2e2;color:#991b1b',
                            'valide_admin' => 'background:#ede9fe;color:#5b21b6',
                            default        => 'background:#fef3c7;color:#92400e',
                        };
                        $badgeIcon = match($statut) {
                            'accepte'      => '✅',
                            'refuse'       => '✕',
                            'valide_admin' => '🔍',
                            default        => '⏳',
                        };
                        $badgeText = match($statut) {
                            'accepte'      => 'Acceptée',
                            'refuse'       => 'Refusée',
                            'valide_admin' => 'Score calculé',
                            'en_attente'   => 'En attente',
                            default        => 'Soumise',
                        };
                        $score = $c->score;
                        $scoreColor = $score >= 70 ? '#10b981' : ($score >= 40 ? '#f59e0b' : '#ef4444');
                    @endphp
                    <tr style="border-bottom:1px solid #f9fafb;transition:background .15s"
                        onmouseover="this.style.background='#f9fafb'"
                        onmouseout="this.style.background='transparent'">

                        <td style="padding:.9rem 1.25rem;font-weight:700;color:#111827">
                            {{ $c->Titre_Poste }}
                        </td>

                        {{-- ✅ Colonne correcte : Nom_Entreprise depuis le join employeur --}}
                        <td style="padding:.9rem 1.25rem;color:#6b7280">
                            {{ $c->Nom_Entreprise ?? '—' }}
                        </td>

                        <td style="padding:.9rem 1.25rem;color:#6b7280">
                            {{ \Carbon\Carbon::parse($c->created_at)->format('d/m/Y') }}
                        </td>

                        <td style="padding:.9rem 1.25rem;font-weight:700;color:{{ $score ? $scoreColor : '#9ca3af' }}">
                            {{ $score ? $score . '%' : '—' }}
                        </td>

                        <td style="padding:.9rem 1.25rem">
                            <span style="{{ $badgeStyle }};padding:.3rem .85rem;border-radius:9999px;font-size:.8rem;font-weight:600;display:inline-flex;align-items:center;gap:.3rem">
                                {{ $badgeIcon }} {{ $badgeText }}
                            </span>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

@endsection
