@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Mes tickets 👤</h1>
    </div>

    <div class="main-content">

        {{-- STATS --}}
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:2rem;">
            <div class="card" style="text-align:center; border-top:4px solid var(--tropical-rain);">
                <div style="font-size:2rem; font-weight:800; color:var(--tropical-rain);">{{ $stats['total'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Total</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--peony-bundle);">
                <div style="font-size:2rem; font-weight:800; color:var(--tomato-jam);">{{ $stats['nouveau'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Nouveaux</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--pure-sun);">
                <div style="font-size:2rem; font-weight:800; color:#7a6a00;">{{ $stats['en_cours'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">En cours</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--limeade);">
                <div style="font-size:2rem; font-weight:800; color:#5a5a00;">{{ $stats['en_test'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">En test</div>
            </div>
        </div>

        {{-- TICKETS --}}
        <div class="card">
            <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">
                Tickets qui me sont assignés
            </h2>
            @forelse($tickets as $ticket)
                <div style="display:flex; justify-content:space-between; align-items:center;
                            padding:0.75rem 0; border-bottom:1px solid #f0f0f0;">
                    <div>
                        <a href="{{ route('tickets.show', $ticket) }}"
                           style="font-weight:600; color:var(--text); text-decoration:none; font-size:0.9rem;">
                            {{ $ticket->title }}
                        </a>
                        <div style="font-size:0.78rem; color:var(--text-light);">
                            {{ $ticket->project->name ?? 'N/A' }}
                        </div>
                    </div>
                    <div style="display:flex; gap:0.5rem; align-items:center;">
                        <span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span>
                        <span class="badge badge-{{ Str::slug($ticket->status) }}">{{ $ticket->status }}</span>
                    </div>
                </div>
            @empty
                <div style="text-align:center; padding:2rem; color:var(--text-light);">
                    Aucun ticket assigné pour le moment. 🎉
                </div>
            @endforelse
        </div>

    </div>
@endsection