<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Gestor Nike')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <header class="site-header">
        <div class="site-header__inner">
            <a class="brand" href="{{ route('productos.index') }}">
                <span class="brand__mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor" width="22" height="22"><path d="M21 8.5c-1.4.6-5.3 2.3-8.7 3.7-3.8 1.6-7 2.9-8.8 2.9-1.2 0-2.1-.5-2.5-1.5-.5-1.3.1-3.1 1.8-5.1-.5 1-.5 1.8-.1 2.4.3.4.8.6 1.5.6 1.3 0 3.7-.8 7.1-2.2L21 5v3.5z"/></svg>
                </span>
                <span class="brand__text">
                    <strong>GESTOR NIKE</strong>
                    <small>Colección &amp; Inventario</small>
                </span>
            </a>

            <nav class="site-nav" aria-label="Navegación principal">
                <a class="site-nav__link {{ request()->routeIs('productos.*') ? 'is-active' : '' }}"
                    href="{{ route('productos.index') }}">Productos</a>

                @auth
                    @can('manage-users')
                        <a class="site-nav__link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}"
                            href="{{ route('admin.users.index') }}">Usuarios</a>
                    @endcan

                    <span class="user-greeting">
                        <span class="user-greeting__dot" aria-hidden="true"></span>
                        {{ auth()->user()->name }}
                    </span>

                    @if (Route::has('profile.edit'))
                        <a class="site-nav__link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}"
                            href="{{ route('profile.edit') }}">Perfil</a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="button button--quiet" type="submit">Salir</button>
                    </form>
                @endauth

                @guest
                    <a class="site-nav__link" href="{{ route('login') }}">Iniciar sesión</a>
                    <a class="button button--small" href="{{ route('register') }}">Crear cuenta</a>
                @endguest
            </nav>
        </div>
    </header>

    <main class="page-shell">
        @if (session('ok'))
            <div class="notice notice--success" role="status">
                <span class="notice__icon" aria-hidden="true">✓</span>
                {{ session('ok') }}
            </div>
        @endif

        @if (session('error'))
            <div class="notice notice--error" role="alert">{{ session('error') }}</div>
        @endif

        @isset($header)
            <div class="page-slot-header">{{ $header }}</div>
        @endisset

        @isset($slot)
            {{ $slot }}
        @else
            @yield('content')
        @endisset
    </main>

    <footer class="site-footer">
        <span>GESTOR NIKE</span>
        <span>Just Do It.</span>
    </footer>
</body>
</html>
