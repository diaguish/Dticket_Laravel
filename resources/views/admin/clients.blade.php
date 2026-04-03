@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Clients 🏢</h1>
    </div>

    <div class="main-content">
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Projets</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($clients as $client)
                        <tr>
                            <td style="font-weight:600;">{{ $client->name }}</td>
                            <td style="color:var(--text-light);">{{ $client->email }}</td>
                            <td>
                                <span class="badge" style="background:var(--autumn-lavender); color:#3a3a7a;">
                                    {{ $client->projects_count }} projet(s)
                                </span>
                            </td>
                            <td style="color:var(--text-light); font-size:0.85rem;">
                                {{ $client->created_at?->format('d/m/Y') ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:var(--text-light); padding:2rem;">
                                Aucun client pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection