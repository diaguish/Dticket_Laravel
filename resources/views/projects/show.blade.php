@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>{{ $project->name }}</h1>
        <div style="display:flex; gap:0.5rem;">
            <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Éditer</a>
            <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Retour</a>
        </div>
    </div>

    <div class="main-content">
        <div class="card" style="margin-bottom:1.5rem;">
            <div style="display:flex; align-items:center; gap:1rem; margin-bottom:0.75rem;">
                <span class="badge badge-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                <span style="color:var(--text-light); font-size:0.85rem;">
                    Client : {{ $project->client->name ?? 'N/A' }}
                </span>
            </div>
            <p style="color:var(--text-light); line-height:1.6;">
                {{ $project->description ?? 'Aucune description.' }}
            </p>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <h2 style="font-size:1.1rem; font-weight:700;">Tickets ({{ $project->tickets->count() }})</h2>
            <a href="{{ route('tickets.create', ['project_id' => $project->id, 'from_project' => 1]) }}"
                class="btn btn-primary">
                + Nouveau ticket
            </a>
        </div>

        @if($project->tickets->isEmpty())
            <div class="card" style="text-align:center; padding:2rem; color:var(--text-light);">
                Aucun ticket sur ce projet.
            </div>
        @else
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Statut</th>
                            <th>Priorité</th>
                            <th>Assigné à</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($project->tickets as $ticket)
                            <tr>
                                <td style="font-weight:600;">{{ $ticket->title }}</td>
                                <td>
                                    <span class="badge badge-{{ Str::slug($ticket->status) }}">
                                        {{ $ticket->status }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-{{ strtolower($ticket->priority) }}">
                                        {{ $ticket->priority }}
                                    </span>
                                </td>
                                <td style="color:var(--text-light);">
                                    {{ $ticket->assignedTo->name ?? 'Non assigné' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection