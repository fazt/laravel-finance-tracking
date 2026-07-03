<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} — @yield('title', 'Panel')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
    <aside class="sidebar" id="sidebar">
        <div class="brand">
            <span class="brand-logo">💰</span>
            <span>Finanzas</span>
        </div>

        <nav class="nav">
            <span class="nav-label">General</span>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="ico">📊</span> Panel
            </a>
            <a href="{{ route('transactions.index') }}" class="nav-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
                <span class="ico">💸</span> Movimientos
            </a>
            <a href="{{ route('categories.index') }}" class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <span class="ico">🏷️</span> Categorías
            </a>
            <a href="{{ route('budgets.index') }}" class="nav-item {{ request()->routeIs('budgets.*') ? 'active' : '' }}">
                <span class="ico">🎯</span> Presupuestos
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-chip">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div>
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="email">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-outline btn-block btn-sm mt-3">Cerrar sesión</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="flex items-center gap-3">
                <button class="menu-toggle" onclick="toggleSidebar()">☰</button>
                <div>
                    <h1>@yield('title', 'Panel')</h1>
                    <div class="subtitle">@yield('subtitle', 'Gestiona tus finanzas personales')</div>
                </div>
            </div>
            <div>@yield('actions')</div>
        </header>

        <main class="content">
            @if (session('status'))
                <div class="alert alert-success">✅ {{ session('status') }}</div>
            @endif
            @if ($errors->any() && ! request()->routeIs('login', 'register'))
                <div class="alert alert-error">⚠️ Revisa los campos del formulario.</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('open');
        document.getElementById('overlay').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>
