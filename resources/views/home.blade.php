<x-layouts.base>

<h1>Home</h1>
@guest
    <p>
        <a href="{{ route('login') }}">Inloggen</a>
        <a href="{{ route('register') }}">Registreren</a>
    </p>
@endguest
@auth
    <p>Welkom, {{ auth()->user()->name }}</p>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Uitloggen</button>
    </form>
@endauth

</x-layouts.base>
