@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>{{ $ticket->title }}</h1>
        <div style="display:flex; gap:0.5rem;">
            @if(auth()->user()->role !== 'client')
                <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-secondary">Éditer</a>
            @endif
            <a href="{{ url()->previous() }}" class="btn btn-secondary">← Retour</a>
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

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:1rem; font-size:0.85rem;">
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

        {{-- Boutons changement de statut (collaborateur seulement) --}}
        @if(auth()->user()->role === 'collaborateur' && auth()->id() === $ticket->assigned_to_user_id)
            <div class="card" style="margin-bottom:1.5rem;">
                <p style="font-weight:600; margin-bottom:0.75rem;">Changer le statut du ticket</p>
                <div style="display:flex; gap:0.75rem; flex-wrap:wrap;">

                    @if($ticket->status === 'Assigné')
                        <form method="POST" action="{{ route('tickets.statut', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="En cours">
                            <button class="btn btn-primary">▶ Prendre en main</button>
                        </form>
                    @endif

                    @if($ticket->status === 'En cours')
                        <form method="POST" action="{{ route('tickets.statut', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="En test">
                            <button class="btn btn-primary" style="background:var(--limeade); color:var(--text);">
                                ✅ Envoyer en test
                            </button>
                        </form>
                    @endif

                </div>
            </div>
        @endif

        {{-- Formulaire saisie de temps (collaborateur seulement) --}}
        @if(auth()->user()->role === 'collaborateur' && in_array($ticket->status, ['En cours', 'Assigné']))
            <div class="card" style="margin-bottom:1.5rem;">
                <p style="font-weight:600; margin-bottom:0.75rem;">⏱ Saisir du temps</p>

                @if(session('success'))
                    <div style="background:#e6f7f4; color:var(--tropical-rain); padding:0.5rem 1rem;
                                border-radius:8px; margin-bottom:1rem; font-size:0.85rem;">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('time-entries.store', $ticket) }}">
                    @csrf
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                        <div class="form-group">
                            <label>Date</label>
                            <input type="date" name="work_date" value="{{ date('Y-m-d') }}" required>
                            @error('work_date') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group">
                            <label>Durée (minutes)</label>
                            <input type="number" name="minutes" min="1" placeholder="Ex: 90" required>
                            @error('minutes') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                        <div class="form-group" style="grid-column:1/-1;">
                            <label>Description du travail</label>
                            <textarea name="comment" rows="2" placeholder="Ex: Correction du bug de login..."></textarea>
                            @error('comment') <div class="form-error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top:0.5rem;">
                        Enregistrer
                    </button>
                </form>
            </div>
        @endif

        {{-- Time entries --}}
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1rem;">
            <h2 style="font-size:1.1rem; font-weight:700;">
                Temps saisi ({{ $ticket->timeEntries->count() }} entrées —
                {{ $ticket->timeEntries->sum('minutes') }} min au total)
            </h2>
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
                            @if(auth()->user()->role !== 'client')
                                <th></th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ticket->timeEntries as $entry)
                            <tr>
                                <td>{{ $entry->work_date }}</td>
                                <td>{{ $entry->user->name ?? 'N/A' }}</td>
                                <td>{{ $entry->minutes }} min</td>
                                <td style="color:var(--text-light);">{{ $entry->comment ?? '—' }}</td>
                                @if(auth()->user()->role !== 'client')
                                    <td>
                                        @if(auth()->id() === $entry->user_id || auth()->user()->role === 'admin')
                                            <form method="POST" action="{{ route('time-entries.destroy', $entry) }}">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                    style="background:none; border:none; color:var(--tomato-jam);
                                                           cursor:pointer; font-size:0.8rem;">
                                                    Supprimer
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection