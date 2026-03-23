@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>{{ $ticket->title }}</h1>
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-secondary">Éditer</a>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Retour</a>
        </div>
    </div>

    <div class="main-content">

        {{-- Infos ticket --}}
        <div class="card" style="margin-bottom:1.5rem;">
            <div style="display:flex; flex-wrap:wrap; gap:0.75rem; margin-bottom:1rem;">
                <span class="badge badge-{{ Str::slug($ticket->status) }}">{{ $ticket->status }}</span>
                <span class="badge badge-{{ strtolower($ticket->priority) }}">{{ $ticket->priority }}</span>
                <span class="badge" style="background:var(--autumn-lavender); color:var(--text);">
                    {{ $ticket->billing_type }}
                </span>
            </div>

            <p style="color:var(--text-light); line-height:1.6; margin-bottom:1rem;">
                {{ $ticket->description ?? 'Aucune description.' }}
            </p>

            <div style="display:grid; grid-template-columns: repeat(3,1fr); gap:1rem; font-size:0.85rem;">
                <div>
                    <span style="color:var(--text-light); display:block;">Projet</span>
                    <strong>{{ $ticket->project->name ?? 'N/A' }}</strong>
                </div>
                <div>
                    <span style="color:var(--text-light); display:block;">Assigné à</span>
                    <strong>{{ $ticket->assignedTo->name ?? 'Non assigné' }}</strong>
                </div>
                <div>
                    <span style="color:var(--text-light); display:block;">Temps estimé</span>
                    <strong>{{ $ticket->estimated_minutes ? $ticket->estimated_minutes . ' min' : 'N/A' }}</strong>
                </div>
            </div>
        </div>

        {{-- Time entries --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <h2 style="font-size:1.1rem; font-weight:700;">
                Temps saisi ({{ $ticket->timeEntries->count() }} entrées)
            </h2>
            {{-- On ajoutera le bouton saisie de temps plus tard --}}
        </div>

        @if($ticket->timeEntries->isEmpty())
            <div class="card" style="text-align:center; padding:2rem; color:var(--text-light);">
                Aucune saisie de temps sur ce ticket.
            </div>
        @else
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Utilisateur</th>
                            <th>Durée</th>
                            <th>Commentaire</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ticket->timeEntries as $entry)
                            <tr>
                                <td>{{ $entry->work_date }}</td>
                                <td>{{ $entry->user->name ?? 'N/A' }}</td>
                                <td>{{ $entry->minutes }} min</td>
                                <td style="color:var(--text-light);">{{ $entry->comment ?? '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection