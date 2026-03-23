@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Modifier — {{ $ticket->title }}</h1>
        <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="main-content">
        <div class="card" style="max-width:650px;">
            <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="title" value="{{ old('title', $ticket->title) }}" required>
                    @error('title') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description', $ticket->description) }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Projet</label>
                        <select name="project_id" required>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ old('project_id', $ticket->project_id) == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Assigné à</label>
                        <select name="assigned_to_user_id">
                            <option value="">-- Non assigné --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to_user_id', $ticket->assigned_to_user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Statut</label>
                        <select name="status" required>
                            @foreach(['Nouveau', 'Assigné', 'En cours', 'En test'] as $s)
                                <option value="{{ $s }}" {{ old('status', $ticket->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Priorité</label>
                        <select name="priority" required>
                            @foreach(['Low', 'Medium', 'Urgent'] as $p)
                                <option value="{{ $p }}" {{ old('priority', $ticket->priority) == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Facturation</label>
                        <select name="billing_type" required>
                            @foreach(['Inclus', 'Facturable'] as $b)
                                <option value="{{ $b }}" {{ old('billing_type', $ticket->billing_type) == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Temps estimé (minutes)</label>
                        <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes', $ticket->estimated_minutes) }}" min="0">
                    </div>
                </div>

                <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection