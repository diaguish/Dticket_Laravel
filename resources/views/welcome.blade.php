<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>dTicket — Gestion de tickets</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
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
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }

        /* ── NAV ── */
        .nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5rem 3rem;
        }

        .nav-brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--tropical-rain);
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-brand span { color: var(--tomato-jam); }

        .nav-links {
            display: flex;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-outline {
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            border: 2px solid var(--tropical-rain);
            color: var(--tropical-rain);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-outline:hover {
            background: var(--tropical-rain);
            color: var(--white);
        }

        .btn-filled {
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            background: var(--tropical-rain);
            color: var(--white);
            font-weight: 600;
            font-size: 0.875rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-filled:hover { background: #006b5c; }

        /* ── HERO ── */
        .hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 5rem 2rem 3rem;
            position: relative;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--autumn-lavender);
            color: #4a4a8a;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            letter-spacing: 0.3px;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: -1.5px;
            margin-bottom: 1.5rem;
            max-width: 700px;
        }

        .hero h1 .highlight-green { color: var(--tropical-rain); }
        .hero h1 .highlight-red   { color: var(--tomato-jam); }

        .hero p {
            font-size: 1.1rem;
            color: var(--text-light);
            max-width: 500px;
            line-height: 1.7;
            margin-bottom: 2.5rem;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .btn-hero {
            padding: 0.85rem 2rem;
            border-radius: 999px;
            font-size: 1rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-hero-primary {
            background: var(--tropical-rain);
            color: var(--white);
            box-shadow: 0 4px 20px rgba(0,132,113,0.3);
        }

        .btn-hero-primary:hover {
            background: #006b5c;
            transform: translateY(-1px);
        }

        .btn-hero-secondary {
            background: var(--white);
            color: var(--text);
            border: 2px solid #e0e0e0;
        }

        .btn-hero-secondary:hover {
            border-color: var(--tropical-rain);
            color: var(--tropical-rain);
        }

        /* ── PALETTE CARDS ── */
        .palette-section {
            padding: 2rem 3rem;
            display: flex;
            justify-content: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .palette-card {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .palette-card:hover { transform: scale(1.1) rotate(3deg); }

        /* ── FEATURES ── */
        .features {
            padding: 4rem 3rem;
            max-width: 1100px;
            margin: 0 auto;
        }

        .features h2 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .features-sub {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 3rem;
            font-size: 0.95rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .feature-card {
            background: var(--white);
            border-radius: 20px;
            padding: 1.75rem;
            border: 1px solid #ececec;
            box-shadow: 0 2px 12px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }

        .feature-card:hover { transform: translateY(-4px); }

        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .feature-card p {
            font-size: 0.875rem;
            color: var(--text-light);
            line-height: 1.6;
        }

        /* ── FOOTER ── */
        .footer {
            text-align: center;
            padding: 2rem;
            color: var(--text-light);
            font-size: 0.8rem;
            border-top: 1px solid #ececec;
        }
    </style>
</head>
<body>

    {{-- NAV --}}
    <nav class="nav">
        <a href="/" class="nav-brand">d<span>Ticket</span></a>
        <div class="nav-links">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-filled">Mon espace →</a>
            @else
                <a href="{{ route('login') }}" class="btn-outline">Se connecter</a>
                <a href="{{ route('register') }}" class="btn-filled">S'inscrire</a>
            @endauth
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <div class="hero-badge">
            ✦ Gestion de tickets simplifiée
        </div>

        <h1>
            Gérez vos projets,<br>
            <span class="highlight-green">suivez vos tickets</span>,<br>
            <span class="highlight-red">maîtrisez</span> votre temps.
        </h1>

        <p>
            dTicket centralise vos projets, tickets et saisies de temps
            en un seul endroit. Simple, rapide, efficace.
        </p>

        <div class="hero-cta">
            @auth
                <a href="{{ url('/dashboard') }}" class="btn-hero btn-hero-primary">
                    Accéder à mon espace →
                </a>
            @else
                <a href="{{ route('register') }}" class="btn-hero btn-hero-primary">
                    Commencer gratuitement →
                </a>
                <a href="{{ route('login') }}" class="btn-hero btn-hero-secondary">
                    Se connecter
                </a>
            @endauth
        </div>
    </section>

    {{-- PALETTE DÉCO --}}
    <div class="palette-section">
        <div class="palette-card" style="background:var(--airplane-view);"></div>
        <div class="palette-card" style="background:var(--peony-bundle);"></div>
        <div class="palette-card" style="background:var(--tropical-rain);"></div>
        <div class="palette-card" style="background:var(--autumn-lavender);"></div>
        <div class="palette-card" style="background:var(--limeade);"></div>
        <div class="palette-card" style="background:var(--tomato-jam);"></div>
        <div class="palette-card" style="background:var(--pure-sun);"></div>
        <div class="palette-card" style="background:var(--bubble-gum);"></div>
    </div>

    {{-- FEATURES --}}
    <section class="features">
        <h2>Tout ce dont vous avez besoin</h2>
        <p class="features-sub">Une plateforme complète pour gérer vos projets de A à Z</p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--autumn-lavender);">📁</div>
                <h3>Gestion de projets</h3>
                <p>Créez et organisez vos projets, suivez leur statut et gérez vos clients facilement.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--peony-bundle);">🎫</div>
                <h3>Suivi de tickets</h3>
                <p>Créez des tickets, assignez-les à votre équipe et suivez leur avancement en temps réel.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--limeade);">⏱️</div>
                <h3>Saisie de temps</h3>
                <p>Enregistrez le temps passé sur chaque ticket pour une facturation précise et transparente.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--airplane-view);">👥</div>
                <h3>Gestion des rôles</h3>
                <p>Admins, collaborateurs, clients — chacun accède uniquement à ce dont il a besoin.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--pure-sun);">📊</div>
                <h3>Priorités claires</h3>
                <p>Low, Medium, Urgent — visualisez d'un coup d'œil ce qui nécessite votre attention.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon" style="background:var(--bubble-gum);">💰</div>
                <h3>Facturation intégrée</h3>
                <p>Distinguez les tâches incluses des tâches facturables pour une gestion financière claire.</p>
            </div>
        </div>
    </section>

    {{-- FOOTER --}}
    <footer class="footer">
        dTicket — Projet fil rouge Laravel &nbsp;·&nbsp; {{ date('Y') }}
    </footer>

</body>
</html>