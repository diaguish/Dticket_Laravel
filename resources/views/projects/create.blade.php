@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Nouveau projet</h1>
        <a href="{{ route('projects.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <div class="main-content">
        <div class="card" style="max-width: 600px;">
            <form method="POST" action="{{ route('projects.store') }}">
                @csrf

                <div class="form-group">
                    <label>Nom du projet</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Ex: Refonte site web" required>
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" placeholder="Décrivez le projet...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Statut</label>
                    <select name="status">
                        <option value="actif" {{ old('status') == 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="archive" {{ old('status') == 'archive' ? 'selected' : '' }}>Archivé</option>
                    </select>
                    @error('status')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Client</label>
                    <select name="client_id">
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}">{{ $client->name }}</option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                    <button type="submit" class="btn btn-primary">Créer le projet</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection