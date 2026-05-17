{{-- resources/views/admin/offres/validation.blade.php --}}
@extends('admin.layouts.app')
@section('content')
<div class="container py-4">
    <h2 class="mb-1">Validation des offres</h2>
    <p class="text-muted mb-4">Offres en attente de validation</p>

    @forelse($offresEnAttente as $offre)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">
                    {{ $offre->Titre_Poste }}
                    <span class="badge bg-warning text-dark">⏳ En attente</span>
                </h5>
                <p class="mb-1">🏢 <strong>Entreprise :</strong> {{ $offre->employeur->Entreprise ?? '—' }}</p>
                <p class="mb-1">📍 <strong>Ville :</strong> {{ $offre->Ville }}</p>
                <p class="mb-1">💼 <strong>Expérience min :</strong> {{ $offre->Experience_Min }} ans</p>
                <p class="mb-1">💰 <strong>Salaire :</strong> {{ $offre->Salaire_Estime }} DT</p>
                <p class="mb-3">🔧 <strong>Compétences :</strong> {{ $offre->Competences_Requises }}</p>

                <div style="display:flex;flex-direction:column;align-items:stretch;gap:.5rem;flex-shrink:0;min-width:130px">
                    <form action="{{ route('admin.offres.approuver', $offre->ID) }}" method="POST" style="margin:0">
                        @csrf
                        <input type="hidden" name="statut_admin" value="approuvee">
                        <button type="submit" style="width:100%;background:#059669;color:#fff;border:none;border-radius:7px;padding:.45rem 1rem;font-size:.8rem;font-weight:600;cursor:pointer">
                            ✅ Approuver
                        </button>
                    </form>
                    <form action="{{ route('admin.offres.rejeter', $offre->ID) }}" method="POST" style="margin:0">
                        @csrf
                        <input type="hidden" name="statut_admin" value="rejetee">
                        <button type="submit" style="width:100%;background:#fee2e2;color:#991b1b;border:none;border-radius:7px;padding:.45rem 1rem;font-size:.8rem;font-weight:600;cursor:pointer">
                            ❌ Rejeter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Aucune offre en attente de validation.
        </div>
    @endforelse
</div>
@endsection