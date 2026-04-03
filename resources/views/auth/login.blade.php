<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion — dTicket</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --airplane-view:   #B0B0E8;
            --peony-bundle:    #FFC0C0;
            --tropical-rain:   #008471;
            --autumn-lavender: #D1CAEA;
            --limeade:         #D6D35F;
            --tomato-jam:      #C45F3F;
            --pure-sun:        #F5E642;
            --bubble-gum:      #F0A0C0;
            --bg:              #F9F8F6;
            --text:            #2C2C2C;
            --text-light:      #7A7A7A;
            --white:           #FFFFFF;
            --radius:          16px;
            --shadow:          0 2px 12px rgba(0,0,0,0.07);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 900px;
            min-height: 520px;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
            margin: 2rem;
        }

        /* ── PANNEAU GAUCHE coloré ── */
        .login-left {
            flex: 1;
            background: var(--tropical-rain);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
        }

        .login-left::after {
            content: '';
            position: absolute;
            bottom: -40px; left: -40px;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
        }

        .login-brand {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.5px;
        }

        .login-brand span { color: var(--pure-sun); }

        .login-tagline {
            color: rgba(255,255,255,0.85);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .login-dots {
            display: flex;
            gap: 0.5rem;
        }

        .login-dots span {
            width: 10px; height: 10px;
            border-radius: 50%;
        }

        /* ── PANNEAU DROIT formulaire ── */
        .login-right {
            flex: 1;
            background: var(--white);
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 0.4rem;
        }

        .login-right p {
            color: var(--text-light);
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.1rem;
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

        .form-group input {
            width: 100%;
            padding: 0.7rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Figtree', sans-serif;
            color: var(--text);
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus {
            border-color: var(--tropical-rain);
        }

        .form-error {
            color: var(--tomato-jam);
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            font-size: 0.85rem;
        }

        .remember-row label {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-light);
            cursor: pointer;
        }

        .remember-row a {
            color: var(--tropical-rain);
            text-decoration: none;
            font-weight: 500;
        }

        .remember-row a:hover { text-decoration: underline; }

        .btn-login {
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
        }

        .btn-login:hover { background: #006b5c; }

        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .register-link a {
            color: var(--tropical-rain);
            font-weight: 600;
            text-decoration: none;
        }

        .register-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-wrapper">

        {{-- GAUCHE --}}
        <div class="login-left">
            <div class="login-brand">d<span>Ticket</span></div>
            <div>
                <p class="login-tagline">
                    Gérez vos projets,<br>
                    suivez vos tickets,<br>
                    maîtrisez votre temps.
                </p>
            </div>
            <div class="login-dots">
                <span style="background:var(--pure-sun);"></span>
                <span style="background:var(--peony-bundle);"></span>
                <span style="background:var(--airplane-view);"></span>
                <span style="background:var(--bubble-gum);"></span>
            </div>
        </div>

        {{-- DROITE --}}
        <div class="login-right">
            <h2>Bon retour 👋</h2>
            <p>Connectez-vous à votre espace</p>

            {{-- Status session --}}
            @if(session('status'))
                <div style="background:#d4f5ec; color:var(--tropical-rain); padding:0.75rem 1rem;
                            border-radius:10px; font-size:0.85rem; margin-bottom:1rem;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           placeholder="exemple@mail.com" required autofocus>
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password"
                           placeholder="••••••••" required>
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember">
                        Se souvenir de moi
                    </label>
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                    @endif
                </div>

                <button type="submit" class="btn-login">Se connecter</button>
            </form>

            <div class="register-link">
                Pas encore de compte ?
                <a href="{{ route('register') }}">S'inscrire</a>
            </div>
        </div>

    </div>

</body>
</html>