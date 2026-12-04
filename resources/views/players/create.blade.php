<x-layouts.base>
<h1>Spelers van {{ $team->name }}</h1>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif
@if ($players->isEmpty())
    <p>Dit team heeft nog geen spelers.</p>
@else
    <ul>
        @foreach ($players as $player)
            <li>{{ $player->name }}</li>
        @endforeach
    </ul>
@endif
<h2>Speler toevoegen</h2>
<form action="{{ route('teams.players.store', $team) }}" method="POST">
    @csrf
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    <label for="name">Naam speler</label><br>
    <input type="text" name="name" id="name" value="{{ old('name') }}"><br>
    <button type="submit">Opslaan</button>
</form>
<p><a href="{{ route('teams.index') }}">Terug naar teams</a></p>
</x-layouts.base>
