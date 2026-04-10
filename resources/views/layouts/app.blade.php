<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'dTicket') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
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
            --monet-ponds: #898E46;
            --bubble-gum: #F0A0C0;
            --bg: #F9F8F6;
            --text: #2C2C2C;
            --text-light: #7A7A7A;
            --white: #FFFFFF;
            --radius: 16px;
            --shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Figtree', sans-serif;
            min-height: 100vh;
        }

        /* ── NAVBAR ── */
        .navbar {
            background: var(--white);
            border-bottom: 2px solid var(--autumn-lavender);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: var(--shadow);
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--tropical-rain);
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .navbar-brand span {
            color: var(--tomato-jam);
        }

        .navbar-links {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-links a {
            text-decoration: none;
            color: var(--text-light);
            font-size: 0.9rem;
            font-weight: 500;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            transition: all 0.2s;
        }

        .navbar-links a:hover {
            background: var(--autumn-lavender);
            color: var(--text);
        }

        .navbar-links a.active {
            background: var(--tropical-rain);
            color: var(--white);
        }

        /* ── FLASH MESSAGES ── */
        .flash {
            max-width: 1100px;
            margin: 1.5rem auto 0;
            padding: 0 1.5rem;
        }

        .flash-success {
            background: #d4f5ec;
            border-left: 4px solid var(--tropical-rain);
            color: var(--tropical-rain);
            padding: 0.8rem 1.2rem;
            border-radius: var(--radius);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .flash-error {
            background: #fde8e2;
            border-left: 4px solid var(--tomato-jam);
            color: var(--tomato-jam);
            padding: 0.8rem 1.2rem;
            border-radius: var(--radius);
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* ── PAGE HEADER ── */
        .page-header {
            max-width: 1100px;
            margin: 2rem auto 0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .page-header h1 {
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--text);
        }

        /* ── MAIN CONTENT ── */
        .main-content {
            max-width: 1100px;
            margin: 1.5rem auto 3rem;
            padding: 0 1.5rem;
        }

        /* ── CARDS ── */
        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 1.5rem;
            border: 1px solid #ececec;
        }

        /* ── BUTTONS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-primary {
            background: var(--tropical-rain);
            color: var(--white);
        }

        .btn-primary:hover {
            background: #006b5c;
        }

        .btn-danger {
            background: var(--peony-bundle);
            color: var(--tomato-jam);
        }

        .btn-danger:hover {
            background: #ffaaaa;
        }

        .btn-secondary {
            background: var(--autumn-lavender);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: #bfbbdd;
        }

        .btn-warning {
            background: var(--pure-sun);
            color: var(--text);
        }

        .btn-warning:hover {
            background: #e0d030;
        }

        /* ── BADGES STATUS ── */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .badge-actif {
            background: #d4f5ec;
            color: var(--tropical-rain);
        }

        .badge-archive {
            background: #ececec;
            color: var(--text-light);
        }

        .badge-nouveau {
            background: var(--peony-bundle);
            color: var(--tomato-jam);
        }

        .badge-assigne {
            background: var(--airplane-view);
            color: #3a3a8a;
        }

        .badge-encours {
            background: var(--pure-sun);
            color: #7a6a00;
        }

        .badge-entest {
            background: var(--limeade);
            color: #5a5a00;
        }

        .badge-low {
            background: #ececec;
            color: var(--text-light);
        }

        .badge-medium {
            background: var(--peony-bundle);
            color: var(--tomato-jam);
        }

        .badge-urgent {
            background: var(--tomato-jam);
            color: var(--white);
        }

        /* ── FORMS ── */
        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1.5px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.95rem;
            font-family: 'Figtree', sans-serif;
            background: var(--white);
            color: var(--text);
            transition: border-color 0.2s;
            outline: none;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: var(--tropical-rain);
        }

        .form-error {
            color: var(--tomato-jam);
            font-size: 0.8rem;
            margin-top: 0.3rem;
        }

        /* ── TABLE ── */
        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .table th {
            text-align: left;
            padding: 0.75rem 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--text-light);
            border-bottom: 2px solid #ececec;
        }

        .table td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f0f0f0;
            vertical-align: middle;
        }

        .table tr:last-child td {
            border-bottom: none;
        }

        .table tr:hover td {
            background: #fafafa;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <a href="{{ route('dashboard') }}" class="navbar-brand">d<span>Ticket</span></a>

        <div class="navbar-links">

            {{-- ADMIN --}}
            @if(Auth::user()->role === 'admin')
                <a href="{{ route('projects.index') }}" class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    Projets
                </a>
                <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                    Tickets
                </a>
                <a href="{{ route('admin.clients') }}" class="{{ request()->routeIs('admin.clients') ? 'active' : '' }}">
                    Clients
                </a>
                <a href="{{ route('admin.collaborateurs') }}"
                    class="{{ request()->routeIs('admin.collaborateurs') ? 'active' : '' }}">
                    Collaborateurs
                </a>
            @endif

            {{-- CLIENT --}}
            @if(Auth::user()->role === 'client')
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Mes projets
                </a>
                <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets.*') ? 'active' : '' }}">
                    Mes tickets
                </a>
            @endif

            {{-- COLLABORATEUR --}}
            @if(Auth::user()->role === 'collaborateur')
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    Mes tickets
                </a>
            @endif

            {{-- COMMUN --}}
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                {{ Auth::user()->name }}
            </a>
            <a href="{{ route('profile.edit') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">
                ⚙️ Paramètres
            </a>

            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                @csrf
                <button type="submit" class="btn btn-secondary" style="font-size:0.8rem; padding: 0.35rem 0.9rem;">
                    Déconnexion
                </button>
            </form>

        </div>
    </nav>
    {{-- FLASH MESSAGES --}}
    @if(session('success'))
        <div class="flash">
            <div class="flash-success">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="flash">
            <div class="flash-error">{{ session('error') }}</div>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    @if(isset($header))
        <div class="page-header">{{ $header }}</div>
    @endif

    {{-- CONTENU --}}
    <main class="main-content">
        @yield('content')
    </main>

</body>

</html>