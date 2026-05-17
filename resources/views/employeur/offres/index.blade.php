@extends('employeur.layouts.app')
@section('title', 'Mes Offres')
@section('content')
    <div class="page-header">
        <div>
            <h2>Mes Offres d'Emploi</h2>
            <p>{{ $offres->count() }} offre(s) publiee(s)</p>
        </div>
        <a href="{{ route('employeur.offres.create') }}" class="btn btn-primary">+ Nouvelle offre</a>
    </div>
    @if($offres->isEmpty())
        <div class="card"><div class="empty"><div class="ico">📭</div><h3>Aucune offre</h3></div></div>
    @else
        @foreach($offres as $offre)
        <div class="card" style="margin-bottom:1.25rem;padding:1.5rem">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:2rem">
                <div style="flex:1;min-width:0">
                    <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.5rem">
                        <h3 style="font-size:1.25rem;font-weight:700;color:#111827">{{ $offre->Titre_Poste }}</h3>
                        <span class="badge badge-green">Active</span>
                    </div>
                    <div class="offre-meta" style="margin-bottom:.75rem">
                        <span>📍 {{ $offre->Ville }}</span>
                        <span>💼 @if($offre->Experience_Min == 0) Debutant @else {{ $offre->Experience_Min }} an(s) @endif</span>
                        @if($offre->Salaire_Estime)<span>💰 {{ number_format($offre->Salaire_Estime, 0, ',', ' ') }} DT/mois</span>@endif
                    </div>
                    <div class="tags-box">
                        @foreach($offre->competences_array as $comp)<span class="tag">{{ $comp }}</span>@endforeach
                    </div>
                </div>
                <div style="display:flex;flex-direction:column;gap:.5rem;min-width:170px;flex-shrink:0">
                    @php $nb = \App\Models\Candidature::where('offre_id', $offre->ID)->where('statut', 'valide_admin')->count(); @endphp
                    <a href="{{ route('employeur.candidats.index') }}?offre_id={{ $offre->ID }}" class="btn btn-blue btn-sm" style="justify-content:center">👥 Voir candidats</a>
                    <a href="{{ route('employeur.offres.edit', $offre->ID) }}" class="btn btn-secondary btn-sm" style="justify-content:center">✏️ Modifier</a>
                    <form method="POST" action="{{ route('employeur.offres.archiver', $offre->ID) }}" onsubmit="return confirm('Archiver?')" style="margin:0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm" style="width:100%;background:#fff7ed;color:#c2410c;border:1px solid #fed7aa">📦 Archiver</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    @endif
@endsection
