<x-layouts.base>

<h1>Home</h1>
<p><a href="{{ route('teams.index') }}">Teams</a></p>
<p><a href="{{ route('matches.index') }}">Wedstrijdschema</a></p>
@guest
    <p>
        <a href="{{ route('login') }}">Inloggen</a>
        <a href="{{ route('register') }}">Registreren</a>
    </p>
@endguest
@auth
    <p>Welkom, {{ auth()->user()->name }}</p>
    <p><a href="{{ route('teams.create') }}">Nieuw team</a></p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Uitloggen</button>
    </form>
@endauth

</x-layouts.base>
