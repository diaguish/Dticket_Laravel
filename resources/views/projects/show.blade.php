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
            <h2 style="font-size:1.1rem; font-weight:700;">
                Tickets — <span id="tickets-count">...</span>
            </h2>
            @if(auth()->user()->role !== 'client')
                <a href="{{ route('tickets.create', ['project_id' => $project->id, 'from_project' => 1]) }}"
                    class="btn btn-primary">
                    + Nouveau ticket
                </a>
            @endif
        </div>

        {{-- Zone chargée via API --}}
        <div id="tickets-container">
            <div class="card" style="text-align:center; padding:2rem; color:var(--text-light);">
                Chargement des tickets...
            </div>
        </div>
    </div>

    <script>
        const projectId = {{ $project->id }};

        fetch(`/api/projects/${projectId}/tickets`)
            .then(res => res.json())
            .then(data => {
                const container = document.getElementById('tickets-container');
                const countEl = document.getElementById('tickets-count');

                countEl.textContent = data.tickets.length;

                if (data.tickets.length === 0) {
                    container.innerHTML = `
                        <div class="card" style="text-align:center; padding:2rem; color:var(--text-light);">
                            Aucun ticket sur ce projet.
                        </div>`;
                    return;
                }

                const rows = data.tickets.map(ticket => `
                    <tr>
                        <td style="font-weight:600;">
                            <a href="/tickets/${ticket.id}" style="color:var(--text); text-decoration:none;">
                                ${ticket.title}
                            </a>
                        </td>
                        <td><span class="badge badge-${slugify(ticket.status)}">${ticket.status}</span></td>
                        <td><span class="badge badge-${ticket.priority.toLowerCase()}">${ticket.priority}</span></td>
                        <td style="color:var(--text-light);">${ticket.assigne_a ?? 'Non assigné'}</td>
                    </tr>
                `).join('');

                container.innerHTML = `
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
                            <tbody>${rows}</tbody>
                        </table>
                    </div>`;
            })
            .catch(err => {
                document.getElementById('tickets-container').innerHTML = `
                    <div class="card" style="text-align:center; padding:2rem; color:var(--tomato-jam);">
                        Erreur lors du chargement des tickets.
                    </div>`;
            });

        // Convertit "En cours" → "en-cours" pour les classes CSS badge
        function slugify(str) {
            return str.toLowerCase()
                      .replace(/ /g, '-')
                      .replace(/é|è|ê/g, 'e')
                      .replace(/à/g, 'a');
        }
    </script>
@endsection