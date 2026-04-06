<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription — dTicket</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --airplane-view: #B0B0E8;
            --peony-bundle: #FFC0C0;
            --tropical-rain: #008471;
            --autumn-lavender: #D1CAEA;
            --limeade: #D6D35F;
            --tomato-jam: #C45F3F;
            --pure-sun: #F5E642;
            --bubble-gum: #F0A0C0;
            --bg: #F9F8F6;
            --text: #2C2C2C;
            --text-light: #7A7A7A;
            --white: #FFFFFF;
            --radius: 16px;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-wrapper {
            display: flex;
            width: 100%;
            max-width: 950px;
            min-height: 580px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0, 0, 0, 0.12);
            margin: 2rem;
        }

        /* ── PANNEAU GAUCHE ── */
        .register-left {
            flex: 1;
            background: var(--autumn-lavender);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .register-left::before {
            content: '';
            position: absolute;
            top: -80px;
            right: -80px;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
        }

        .register-left::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.15);
        }

        .register-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--tropical-rain);
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .register-brand span {
            color: var(--tomato-jam);
        }

        .register-steps {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            z-index: 1;
        }

        .register-step {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .step-dot {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .register-step p {
            font-size: 0.9rem;
            font-weight: 600;
            color: #3a3a7a;
        }

        .register-dots {
            display: flex;
            gap: 0.5rem;
        }

        .register-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        /* ── PANNEAU DROIT ── */
        .register-right {
            flex: 1.2;
            background: var(--white);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .register-right h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.4rem;
        }

        .register-right>p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 1.75rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-light);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Figtree', sans-serif;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s;
            background: var(--white);
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: var(--tropical-rain);
        }

        .form-error {
            color: var(--tomato-jam);
            font-size: 0.78rem;
            margin-top: 0.25rem;
        }

        .btn-register {
            width: 100%;
            padding: 0.8rem;
            background: var(--tropical-rain);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            font-family: 'Figtree', sans-serif;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 0.5rem;
        }

        .btn-register:hover {
            background: #006b5c;
        }

        .login-link {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .login-link a {
            color: var(--tropical-rain);
            font-weight: 600;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="register-wrapper">

        {{-- GAUCHE --}}
        <div class="register-left">
            <a href="/" class="register-brand">d<span>Ticket</span></a>

            <div class="register-steps">
                <div class="register-step">
                    <div class="step-dot" style="background:var(--tropical-rain);">✓</div>
                    <p style="color:white;">Créez votre compte</p>
                </div>
                <div class="register-step">
                    <div class="step-dot" style="background:rgba(255,255,255,0.5);">2</div>
                    <p>Créez votre premier projet</p>
                </div>
                <div class="register-step">
                    <div class="step-dot" style="background:rgba(255,255,255,0.5);">3</div>
                    <p>Ajoutez vos tickets</p>
                </div>
                <div class="register-step">
                    <div class="step-dot" style="background:rgba(255,255,255,0.5);">4</div>
                    <p>Suivez votre temps</p>
                </div>
            </div>

            <div class="register-dots">
                <span style="background:var(--tropical-rain);"></span>
                <span style="background:var(--peony-bundle);"></span>
                <span style="background:var(--pure-sun);"></span>
                <span style="background:var(--bubble-gum);"></span>
            </div>
        </div>

        {{-- DROITE --}}
        <div class="register-right">
            <h2>Créer un compte 🎉</h2>
            <p>Rejoignez dTicket et gérez vos projets</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-grid">

                    <div class="form-group full">
                        <label>Nom complet</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="Jean Dupont" required
                            autofocus>
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group full">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="jean@exemple.com"
                            required>
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                        @error('password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Confirmer</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" required>
                    </div>

                    <div class="form-group full">
                        <label>Je suis</label>
                        <select name="role">
                            <option value="collaborateur" {{ old('role') == 'collaborateur' ? 'selected' : '' }}>
                                👤 Collaborateur
                            </option>
                            <option value="client" {{ old('role') == 'client' ? 'selected' : '' }}>
                                🏢 Client / Entreprise
                            </option>
                        </select>
                        @error('role')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <button type="submit" class="btn-register">Créer mon compte →</button>
            </form>

            <div class="login-link">
                Déjà un compte ?
                <a href="{{ route('login') }}">Se connecter</a>
            </div>
        </div>

    </div>

</body>

</html>