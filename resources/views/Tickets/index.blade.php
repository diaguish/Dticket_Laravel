@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Tous les tickets</h1>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Nouveau ticket</a>
    </div>

    <div class="main-content">
        @if($tickets->isEmpty())
            <div class="card" style="text-align:center; padding:3rem; color:var(--text-light);">
                <p style="font-size:1.1rem;">Aucun ticket pour le moment.</p>
                <a href="{{ route('tickets.create') }}" class="btn btn-primary" style="margin-top:1rem;">
                    Créer mon premier ticket
                </a>
            </div>
        @else
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Projet</th>
                            <th>Statut</th>
                            <th>Priorité</th>
                            <th>Assigné à</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td>
                                    <a href="{{ route('tickets.show', $ticket) }}"
                                       style="font-weight:600; color:var(--tropical-rain); text-decoration:none;">
                                        {{ $ticket->title }}
                                    </a>
                                </td>
                                <td style="color:var(--text-light);">
                                    {{ $ticket->project->name ?? 'N/A' }}
                                </td>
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
                                <td>
                                    <div style="display:flex; gap:0.5rem;">
                                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-secondary">Éditer</a>
                                        <form method="POST" action="{{ route('tickets.destroy', $ticket) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Supprimer ce ticket ?')">
                                                Supprimer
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