@extends('layouts.app')

@section('content')
    <div class="page-header">
        <h1>⚙️ Paramètres du compte</h1>
    </div>

    <div class="main-content">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">

            {{-- INFORMATIONS PERSONNELLES --}}
            <div class="card">
                <h2 style="font-size:1rem; font-weight:700; margin-bottom:1.5rem;">
                    👤 Informations personnelles
                </h2>

                @if(session('status') === 'profile-updated')
                    <div style="background:#d4f5ec; color:var(--tropical-rain); padding:0.6rem 1rem;
                                border-radius:8px; margin-bottom:1rem; font-size:0.85rem; font-weight:500;">
                        ✓ Profil mis à jour avec succès.
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label>Nom complet</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Adresse email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label>Rôle</label>
                        <input type="text" value="{{ ucfirst($user->role) }}" disabled
                               style="background:#f5f5f5; color:var(--text-light); cursor:not-allowed;">
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                        Sauvegarder
                    </button>
                </form>
            </div>

            {{-- CHANGER MOT DE PASSE --}}
            <div class="card">
                <h2 style="font-size:1rem; font-weight:700; margin-bottom:1.5rem;">
                    🔒 Changer le mot de passe
                </h2>

                @if(session('status') === 'password-updated')
                    <div style="background:#d4f5ec; color:var(--tropical-rain); padding:0.6rem 1rem;
                                border-radius:8px; margin-bottom:1rem; font-size:0.85rem; font-weight:500;">
                        ✓ Mot de passe mis à jour.
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Mot de passe actuel</label>
                        <input type="password" name="current_password" required>
                        @error('current_password', 'updatePassword')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nouveau mot de passe</label>
                        <input type="password" name="password" required>
                        @error('password', 'updatePassword')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%; justify-content:center;">
                        Mettre à jour
                    </button>
                </form>
            </div>

            {{-- SUPPRIMER LE COMPTE --}}
            <div class="card" style="border-left:4px solid var(--tomato-jam); grid-column:1/-1;">
                <h2 style="font-size:1rem; font-weight:700; margin-bottom:0.5rem; color:var(--tomato-jam);">
                    🗑️ Supprimer le compte
                </h2>
                <p style="color:var(--text-light); font-size:0.85rem; margin-bottom:1rem;">
                    Cette action est irréversible. Toutes vos données seront supprimées définitivement.
                </p>

                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Êtes-vous sûr ? Cette action est irréversible.')">
                    @csrf
                    @method('DELETE')

                    <div class="form-group" style="max-width:300px;">
                        <label>Confirmez votre mot de passe</label>
                        <input type="password" name="password" required>
                        @error('password', 'userDeletion')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger">
                        Supprimer définitivement mon compte
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection