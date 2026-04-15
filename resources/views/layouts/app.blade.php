<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Room 107') — Room 107</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ── Base ───────────────────────────────────────── */
        body { background-color: #0f0f0f; color: #d0d0d0; }

        /* ── Textes ─────────────────────────────────────── */
        /* Écrase le gris trop foncé de Bootstrap en dark mode */
        .text-secondary        { color: #aaa !important; }
        p.text-secondary,
        li.text-secondary,
        span.text-secondary,
        .text-secondary.small  { color: #bbb !important; }
        .text-muted            { color: #888 !important; }
        h1,h2,h3,h4,h5,h6     { color: #f0f0f0; }

        /* ── Navbar ─────────────────────────────────────── */
        .navbar-brand { font-weight: 800; letter-spacing: 2px; color: #ff3c3c !important; }
        .nav-link { color: #bbb !important; }
        .nav-link:hover, .nav-link.active { color: #ff3c3c !important; }
        .dropdown-menu { background-color: #1c1c1c; border-color: #333; }
        .dropdown-item { color: #d0d0d0; }
        .dropdown-item:hover { background-color: #2a2a2a; color: #ff3c3c; }

        /* ── Cards ──────────────────────────────────────── */
        .card         { background-color: #1a1a1a; border: 1px solid #2d2d2d; }
        .card-header  { background-color: #141414; border-bottom: 1px solid #2d2d2d; }
        .card-footer  { background-color: #141414; border-top: 1px solid #2d2d2d; }
        .card-text    { color: #bbb; }

        /* Image placeholder quand pas d'image uploadée */
        .room-img {
            width: 100%; height: 180px; object-fit: cover;
            border-bottom: 1px solid #2d2d2d;
        }
        .room-img-placeholder {
            width: 100%; height: 180px;
            background: linear-gradient(135deg, #1a0000 0%, #111 50%, #000d1a 100%);
            display: flex; align-items: center; justify-content: center;
            border-bottom: 1px solid #2d2d2d;
            font-size: 3rem; color: #333;
        }

        /* Hover carte */
        .room-card { transition: border-color .2s, transform .2s; }
        .room-card:hover { border-color: #ff3c3c !important; transform: translateY(-3px); }

        /* ── Badges difficulté ──────────────────────────── */
        .badge-difficulty-easy   { background-color: #198754; color: #fff; }
        .badge-difficulty-medium { background-color: #e0a800; color: #111; }
        .badge-difficulty-hard   { background-color: #dc3545; color: #fff; }

        /* ── Hero ───────────────────────────────────────── */
        .hero {
            background: linear-gradient(135deg, #1a0000 0%, #0f0f0f 60%, #000d1a 100%);
            border-bottom: 2px solid #ff3c3c;
        }

        /* ── Table ──────────────────────────────────────── */
        .table {
            --bs-table-bg: #1a1a1a;
            --bs-table-color: #d0d0d0;
            --bs-table-border-color: #2d2d2d;
            --bs-table-hover-bg: #222;
            --bs-table-hover-color: #f0f0f0;
            --bs-table-striped-bg: #1e1e1e;
        }
        .table thead th { color: #999; font-size: .8rem; text-transform: uppercase;
                          letter-spacing: .05em; border-bottom-color: #333; }
        .table td { vertical-align: middle; }

        /* ── Boutons outline sur fond sombre ────────────── */
        .btn-outline-secondary {
            border-color: #555; color: #ccc;
        }
        .btn-outline-secondary:hover {
            background-color: #333; border-color: #777; color: #fff;
        }

        /* ── Formulaires ────────────────────────────────── */
        .form-label { color: #c8c8c8; }
        .form-check-label { color: #c0c0c0; }
        .form-control, .form-select {
            background-color: #1a1a1a; border-color: #444; color: #e0e0e0;
        }
        .form-control::placeholder { color: #555; }
        .form-control:focus, .form-select:focus {
            background-color: #1a1a1a; border-color: #ff3c3c;
            color: #e0e0e0; box-shadow: 0 0 0 .2rem rgba(255,60,60,.2);
        }
        .form-select option { background-color: #1a1a1a; color: #e0e0e0; }
        .form-text { color: #888; }
        .invalid-feedback { color: #ff6b6b; }

        /* ── List group ─────────────────────────────────── */
        .list-group-item.bg-transparent {
            color: #bbb !important; background: transparent !important;
        }
        .list-group-item.bg-transparent strong { color: #f0f0f0 !important; }

        /* ── Alerts ─────────────────────────────────────── */
        .alert-secondary { background-color: #1e1e1e; border-color: #333; color: #aaa; }
        .alert-success   { background-color: #0d2b1a; border-color: #198754; color: #6fda9e; }
        .alert-danger    { background-color: #2b0d0d; border-color: #dc3545; color: #f08080; }

        /* ── Input group ────────────────────────────────── */
        .input-group-text {
            background-color: #222; border-color: #444; color: #aaa;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-black border-bottom border-danger">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-door-closed-fill"></i> ROOM 107
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                       href="{{ route('home') }}">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('escape-rooms.*') ? 'active' : '' }}"
                       href="{{ route('escape-rooms.index') }}">Les Salles</a>
                </li>
                @auth
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('reservations.*') ? 'active' : '' }}"
                       href="{{ route('reservations.index') }}">Mes Réservations</a>
                </li>
                @if(auth()->user()->isAdmin())
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') ? 'active' : '' }}"
                       href="#" data-bs-toggle="dropdown">Admin</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.escape-rooms.index') }}">
                            <i class="bi bi-door-open"></i> Gérer les salles</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.themes.index') }}">
                            <i class="bi bi-tags"></i> Gérer les thèmes</a></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li><a class="dropdown-item" href="{{ route('reservations.index') }}">
                            <i class="bi bi-calendar-check"></i> Toutes les réservations</a></li>
                    </ul>
                </li>
                @endif
                @endauth
            </ul>

            <ul class="navbar-nav">
                @guest
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-danger btn-sm ms-2" href="{{ route('register') }}">S'inscrire</a>
                </li>
                @else
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        @if(auth()->user()->isAdmin())
                            <span class="badge bg-danger ms-1">Admin</span>
                        @endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.edit') }}">
                            <i class="bi bi-gear"></i> Profil</a></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</main>

<footer class="border-top border-secondary mt-5 py-4 text-center text-muted small">
    <span class="text-danger fw-bold">ROOM 107</span> &mdash; Escape Game Campus &copy; {{ date('Y') }}
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
