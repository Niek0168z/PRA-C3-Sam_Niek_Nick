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

<h2>Ranglijst</h2>

<table>
    <thead>
        <tr>
            <th>Positie</th>
            <th>Team</th>
            <th>Gespeeld</th>
            <th>Gewonnen</th>
            <th>Gelijk</th>
            <th>Verloren</th>
            <th>Voor</th>
            <th>Tegen</th>
            <th>Doelsaldo</th>
            <th>Punten</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($standings as $standing)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $standing['team']->name }}</td>
                <td>{{ $standing['played'] }}</td>
                <td>{{ $standing['won'] }}</td>
                <td>{{ $standing['drawn'] }}</td>
                <td>{{ $standing['lost'] }}</td>
                <td>{{ $standing['goals_for'] }}</td>
                <td>{{ $standing['goals_against'] }}</td>
                <td>{{ $standing['goals_for'] - $standing['goals_against'] }}</td>
                <td>{{ $standing['points'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="10">Er zijn nog geen teams.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</x-layouts.base>
