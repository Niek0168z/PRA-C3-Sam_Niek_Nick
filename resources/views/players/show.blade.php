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
<p><a href="{{ route('teams.index') }}">Terug naar teams</a></p>
</x-layouts.base>
