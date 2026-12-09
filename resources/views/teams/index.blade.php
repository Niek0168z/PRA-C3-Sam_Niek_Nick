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
            <li>{{ $team->name }} (coach: {{ $team->coach->name }}) - {{ $team->goals_scored ?? 0 }} doelpunten</li>
        @endforeach
    </ul>
@endif
<p><a href="{{ url('/') }}">Home</a></p>
</x-layouts.base>
