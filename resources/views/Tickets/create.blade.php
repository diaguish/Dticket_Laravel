@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Nouveau ticket</h1>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="main-content">
        <div class="card" style="max-width:650px;">
            <form method="POST" action="{{ route('tickets.store') }}">
                @csrf

                <div class="form-group">
                    <label>Titre</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Ex: Bug page login" required>
                    @error('title') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4"
                        placeholder="Décrivez le ticket...">{{ old('description') }}</textarea>
                    @error('description') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                    <div class="form-group">
                        <label>Projet</label>
                        <select name="project_id" required>
                            <option value="">-- Choisir --</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ (old('project_id', $selectedProjectId) == $project->id) ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('project_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Assigné à</label>
                        <select name="assigned_to_user_id">
                            <option value="">-- Non assigné --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('assigned_to_user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Statut</label>
                        <select name="status" required>
                            @foreach(['Nouveau', 'Assigné', 'En cours', 'En test'] as $s)
                                <option value="{{ $s }}" {{ old('status', 'Nouveau') == $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Priorité</label>
                        <select name="priority" required>
                            @foreach(['Low', 'Medium', 'Urgent'] as $p)
                                <option value="{{ $p }}" {{ old('priority', 'Medium') == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                        @error('priority') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Facturation</label>
                        <select name="billing_type" required>
                            @foreach(['Inclus', 'Facturable'] as $b)
                                <option value="{{ $b }}" {{ old('billing_type', 'Inclus') == $b ? 'selected' : '' }}>{{ $b }}
                                </option>
                            @endforeach
                        </select>
                        @error('billing_type') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Temps estimé (minutes)</label>
                        <input type="number" name="estimated_minutes" value="{{ old('estimated_minutes') }}" min="0"
                            placeholder="Ex: 120">
                        @error('estimated_minutes') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary">Créer le ticket</button>
                    <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection