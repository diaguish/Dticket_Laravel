@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Mes Projets</h1>
        <a href="{{ route('projects.create') }}" class="btn btn-primary">+ Nouveau projet</a>
    </div>

    <div class="main-content">
        @if($projects->isEmpty())
            <div class="card" style="text-align:center; padding: 3rem; color: var(--text-light);">
                <p style="font-size:1.1rem;">Aucun projet pour le moment.</p>
                <a href="{{ route('projects.create') }}" class="btn btn-primary" style="margin-top:1rem;">
                    Créer mon premier projet
                </a>
            </div>
        @else
            <div class="card">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Description</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td>
                                    <a href="{{ route('projects.show', $project) }}"
                                       style="font-weight:600; color:var(--tropical-rain); text-decoration:none;">
                                        {{ $project->name }}
                                    </a>
                                </td>
                                <td style="color:var(--text-light);">
                                    {{ Str::limit($project->description, 60) }}
                                </td>
                                <td>
                                    <span class="badge badge-{{ $project->status }}">
                                        {{ ucfirst($project->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex; gap:0.5rem;">
                                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-secondary">Éditer</a>
                                        <form method="POST" action="{{ route('projects.destroy', $project) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger"
                                                onclick="return confirm('Supprimer ce projet ?')">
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