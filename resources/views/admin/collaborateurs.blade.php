@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>Collaborateurs 👥</h1>
    </div>

    <div class="main-content">
        <div class="card">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Email</th>
                        <th>Tickets assignés</th>
                        <th>Inscrit le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($collaborateurs as $collab)
                        <tr>
                            <td style="font-weight:600;">{{ $collab->name }}</td>
                            <td style="color:var(--text-light);">{{ $collab->email }}</td>
                            <td>
                                <span class="badge" style="background:var(--airplane-view); color:#3a3a8a;">
                                    {{ $collab->assigned_tickets_count }} ticket(s)
                                </span>
                            </td>
                            <td style="color:var(--text-light); font-size:0.85rem;">
                                {{ $collab->created_at?->format('d/m/Y') ?? 'N/A' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; color:var(--text-light); padding:2rem;">
                                Aucun collaborateur pour le moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection