@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Modifier — {{ $project->name }}</h1>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="main-content">
        <div class="card" style="max-width: 600px;">
            <form method="POST" action="{{ route('projects.update', $project) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nom du projet</label>
                    <input type="text" name="name" value="{{ old('name', $project->name) }}" required>
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4">{{ old('description', $project->description) }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Statut</label>
                    <select name="status">
                        <option value="actif" {{ old('status', $project->status) == 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="archive" {{ old('status', $project->status) == 'archive' ? 'selected' : '' }}>Archivé</option>
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection