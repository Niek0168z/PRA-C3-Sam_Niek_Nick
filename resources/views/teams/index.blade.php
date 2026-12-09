<x-layouts.base>
<h1>Teams</h1>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif
@auth
    <p><a href="{{ route('teams.create') }}">Nieuw team</a></p>
@endauth
@if ($teams->isEmpty())
    <p>Er zijn nog geen teams.</p>
@else
    <ul>
        @foreach ($teams as $team)
            <li>
                <strong>{{ $team->name }}</strong>
                (coach: {{ $team->coach->name }})
                &ndash; {{ $team->goals_scored ?? 0 }} doelpunten
                {{ $team->name }} (coach: {{ $team->coach->name }})

                <a href="{{ route('teams.players.show', $team) }}">Bekijk spelers</a>

                @can('addPlayer', $team)
                    <a href="{{ route('teams.players.create', $team) }}">Spelers toevoegen</a>
                @endcan
            </li>
        @endforeach
    </ul>
@endif
<p><a href="{{ url('/') }}">Home</a></p>
</x-layouts.base>
