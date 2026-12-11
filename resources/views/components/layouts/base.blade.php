@props(['title' => null])
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? $title.' · ' : '' }}Voetbalcompetitie</title>
    <link rel="stylesheet" href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @php
        $navLinkClass = fn (bool $isActive) => $isActive ? 'site-nav-link is-active' : 'site-nav-link';
    @endphp

    <header class="site-header">
        <div class="page-width site-header-content">
            <a href="{{ route('home') }}" class="site-header-logo-link">
                <x-logo />
                <span class="site-header-name">Voetbalcompetitie</span>
            </a>

            <nav class="site-nav">
                <a href="{{ route('home') }}" class="{{ $navLinkClass(request()->routeIs('home')) }}">Stand</a>
                <a href="{{ route('teams.index') }}" class="{{ $navLinkClass(request()->routeIs('teams.index', 'teams.players.*')) }}">Teams</a>
                <a href="{{ route('matches.index') }}" class="{{ $navLinkClass(request()->routeIs('matches.*')) }}">Wedstrijden</a>
                <a href="{{ route('teams.goals') }}" class="{{ $navLinkClass(request()->routeIs('teams.goals')) }}">Doelpunten</a>

                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ url('/admin') }}" class="{{ $navLinkClass(request()->is('admin*')) }}">Beheer</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="site-nav-logout">
                        @csrf
                        <x-button variant="secondary" size="small">Uitloggen</x-button>
                    </form>
                @endauth

                @guest
                    <span class="site-nav-divider"></span>
                    <x-button :href="route('login')" variant="secondary" size="small">Inloggen</x-button>
                    <x-button :href="route('register')" size="small">Registreren</x-button>
                @endguest
            </nav>
        </div>
    </header>

    <main class="page-width site-main">
        @if (session('status'))
            <div class="status-message">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>

    <footer class="site-footer">
        <div class="page-width site-footer-text">
            Voetbalcompetitie · elk team speelt tegen elk ander team
        </div>
    </footer>
</body>
</html>
