@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Mes projets 🏢</h1>
    </div>

    <div class="main-content">

        {{-- STATS --}}
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; margin-bottom:2rem;">
            <div class="card" style="text-align:center; border-top:4px solid var(--tropical-rain);">
                <div style="font-size:2rem; font-weight:800; color:var(--tropical-rain);">{{ $projets->count() }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Projets</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--airplane-view);">
                <div style="font-size:2rem; font-weight:800; color:#3a3a8a;">{{ $tickets->count() }}</div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">Tickets</div>
            </div>
            <div class="card" style="text-align:center; border-top:4px solid var(--pure-sun);">
                <div style="font-size:2rem; font-weight:800; color:#7a6a00;">
                    {{ $tickets->where('status', 'En cours')->count() }}
                </div>
                <div style="color:var(--text-light); font-size:0.85rem; margin-top:0.25rem;">En cours</div>
            </div>
        </div>

        {{-- PROJETS --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Mes projets</h2>
            @forelse($projets as $project)
                <div style="display:flex; justify-content:space-between; align-items:center;
                            padding:0.75rem 0; border-bottom:1px solid #f0f0f0;">
                    <div>
                        <a href="{{ route('projects.show', $project) }}"
                           style="font-weight:600; color:var(--tropical-rain); text-decoration:none;">
                            {{ $project->name }}
                        </a>
                        <div style="font-size:0.78rem; color:var(--text-light);">
                            {{ $project->tickets_count }} ticket(s)
                        </div>
                    </div>
                    <span class="badge badge-{{ $project->status }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>
            @empty
                <p style="color:var(--text-light);">Aucun projet pour le moment.</p>
            @endforelse
        </div>

        {{-- TICKETS RÉCENTS --}}
        <div class="card">
            <h2 style="font-size:1rem; font-weight:700; margin-bottom:1rem;">Tickets récents</h2>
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
                <p style="color:var(--text-light);">Aucun ticket pour le moment.</p>
            @endforelse
        </div>

    </div>
@endsection