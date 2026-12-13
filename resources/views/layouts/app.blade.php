<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Jadwal Kereta Eropa') — crud_uas_251011700015</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root { --db-red: #EC0016; --navy: #0F2A44; }
        body { background: #f4f6f8; }
        .navbar-brand { font-weight: 800; letter-spacing: .5px; }
        .hero { background: linear-gradient(135deg, var(--navy) 0%, #16406b 60%, var(--db-red) 130%); color: #fff; border-radius: 0 0 1.5rem 1.5rem; }
        .btn-red { background: var(--db-red); color: #fff; }
        .btn-red:hover { background: #c40012; color: #fff; }
        .schedule-card { border: 0; border-radius: 1rem; overflow: hidden; transition: transform .15s ease, box-shadow .15s ease; }
        .schedule-card:hover { transform: translateY(-4px); box-shadow: 0 .75rem 1.5rem rgba(15,42,68,.18); }
        .time-big { font-size: 1.6rem; font-weight: 800; line-height: 1; }
        .route-line { height: 3px; background: linear-gradient(90deg, var(--db-red), #ffc107); border-radius: 3px; position: relative; }
        .route-line::after { content: "●"; position: absolute; right: -4px; top: -11px; color: var(--db-red); }
        .badge-train { background: var(--navy); }
        footer { color: #6c757d; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background: var(--navy);">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">🚆 Kereta Eropa</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active fw-semibold' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active fw-semibold' : '' }}" href="{{ route('about') }}">About</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active fw-semibold' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.jadwal.index') }}">Kelola Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('admin.jadwal.export-pdf') }}">Export PDF</a></li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">@csrf
                            <button class="btn btn-sm btn-red ms-2">Logout ({{ auth()->user()->username }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="btn btn-sm btn-red ms-2" href="{{ route('login') }}">Login Admin</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</main>

<footer class="text-center py-4">
    <small>Jadwal Kereta Eropa — UAS Rekayasa Web &bull; Saiful Adam Anshori — NIM 251011700015 &bull; Kelas 03SIFE004</small>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
