```php
@extends('candidat.layouts.app')
@section('title', 'Notifications')

@section('content')

<div style="max-width:900px;margin:0 auto;padding:2rem 1.5rem">

    <h2 style="font-size:1.75rem;font-weight:800;color:#111827;margin-bottom:1.75rem">
        Notifications
    </h2>

    {{-- Notification bienvenue --}}
    <div style="background:#f5f3ff;border-left:4px solid #6366f1;border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1rem;box-shadow:0 1px 4px rgba(0,0,0,.06)">
        <div style="display:flex;justify-content:space-between;margin-bottom:.4rem">
            <span style="font-weight:700;color:#1f2937">👋 Bienvenue {{ Auth::guard('candidat')->user()->Prenom }} !</span>
            <span style="font-size:.8rem;color:#9ca3af">Aujourd'hui</span>
        </div>
        <p style="color:#4b5563;font-size:.9rem">Votre compte a été créé avec succès. Complétez votre profil pour maximiser vos chances !</p>
    </div>

    {{-- Notifications de la DB --}}
    @forelse($notifications as $notif)
        <div style="background:{{ $notif->lu ? '#fff' : '#fefce8' }};border-left:4px solid {{ $notif->lu ? '#e5e7eb' : '#f59e0b' }};border-radius:.75rem;padding:1.25rem 1.5rem;margin-bottom:1rem;box-shadow:0 1px 4px rgba(0,0,0,.06)">
            <div style="display:flex;justify-content:space-between;margin-bottom:.4rem">
                <span style="font-weight:700;color:#1f2937">{{ $notif->lu ? '🔔' : '🔴' }} Notification</span>
                <span style="font-size:.8rem;color:#9ca3af">{{ \Carbon\Carbon::parse($notif->created_at)->format('d/m/Y') }}</span>
            </div>
            <p style="color:#4b5563;font-size:.9rem">{{ $notif->message }}</p>
        </div>
    @empty
        {{-- rien à afficher en plus --}}
    @endforelse

</div>

@endsection
