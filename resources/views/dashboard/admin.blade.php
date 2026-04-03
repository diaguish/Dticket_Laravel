@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Tableau de bord Admin 👑</h1>
    </div>

    <div class="main-content">

        {{-- STATS --}}
        <div style="display:grid; grid-template-columns:repeat(4,1fr); gap:1rem; margin-bottom:2rem;">
            <div class="card" style="text-align:center; border-top:4px solid var(--tropical-rain);">
                <div style="font-size:2rem; font-weight:800; color:var(--tropical-rain);">{{ $stats['projets'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Projets</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--airplane-view);">
                <div style="font-size:2rem; font-weight:800; color:#3a3a8a;">{{ $stats['tickets'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Tickets</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--bubble-gum);">
                <div style="font-size:2rem; font-weight:800; color:#a0407a;">{{ $stats['clients'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Clients</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--pure-sun);">
                <div style="font-size:2rem; font-weight:800; color:#7a6a00;">{{ $stats['collaborateurs'] }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Collaborateurs</div>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

            {{-- DERNIERS TICKETS --}}
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h2 style="font-size:1rem; font-weight:700;">Derniers tickets</h2>
                    <a href="{{ route('tickets.index') }}" style="font-size:0.8rem; color:var(--tropical-rain); text-decoration:none;">
                        Voir tout →
                    </a>
                </div>
                @forelse($derniers_tickets as $ticket)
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
                        <span class="badge badge-{{ Str::slug($ticket->status) }}">
                            {{ $ticket->status }}
                        </span>
                    </div>
                @empty
                    <p style="color:var(--text-light); font-size:0.9rem;">Aucun ticket.</p>
                @endforelse
            </div>

            {{-- DERNIERS PROJETS --}}
            <div class="card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h2 style="font-size:1rem; font-weight:700;">Derniers projets</h2>
                    <a href="{{ route('projects.index') }}" style="font-size:0.8rem; color:var(--tropical-rain); text-decoration:none;">
                        Voir tout →
                    </a>
                </div>
                @forelse($derniers_projets as $project)
                    <div style="display:flex; justify-content:space-between; align-items:center;
                                padding:0.75rem 0; border-bottom:1px solid #f0f0f0;">
                        <div>
                            <a href="{{ route('projects.show', $project) }}"
                               style="font-weight:600; color:var(--text); text-decoration:none; font-size:0.9rem;">
                                {{ $project->name }}
                            </a>
                            <div style="font-size:0.78rem; color:var(--text-light);">
                                {{ $project->client->name ?? 'N/A' }}
                            </div>
                        </div>
                        <span class="badge badge-{{ $project->status }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                @empty
                    <p style="color:var(--text-light); font-size:0.9rem;">Aucun projet.</p>
                @endforelse
            </div>

        </div>
    </div>
@endsection