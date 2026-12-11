<x-layouts.base :title="$team->name">
@php
    $goals = $team->matchTeams()->sum('goals');
@endphp

<a href="{{ route('teams.index') }}" class="back-link">← Alle teams</a>

<x-card class="team-header-card">
    <div class="team-header">
        <div class="team-summary">
            <x-logo size="large" />
            <div class="team-summary-text">
                <h1 class="team-header-name">{{ $team->name }}</h1>
                @if ($team->coach)
                    <p class="text-muted">Coach: {{ $team->coach->name }}</p>
                @endif
            </div>
        </div>
        <div class="team-stats">
            <div class="team-stat">
                <p class="team-stat-label">Spelers</p>
                <p class="team-stat-value">{{ $players->count() }}</p>
            </div>
            <div class="team-stat">
                <p class="team-stat-label">Doelpunten</p>
                <p class="team-stat-value">{{ $goals }}</p>
            </div>
        </div>
    </div>
</x-card>

<x-card>
    <div class="card-header">
        <h2 class="small-heading">Spelers</h2>
        @can('addPlayer', $team)
            <x-button :href="route('teams.players.create', $team)" size="small">Spelers toevoegen</x-button>
        @endcan
    </div>
    @if ($players->isEmpty())
        <p class="text-muted">Dit team heeft nog geen spelers.</p>
    @else
        <ul class="player-list player-list-grid">
            @foreach ($players as $player)
                <li class="player-item">
                    <span class="player-avatar">{{ strtoupper(mb_substr($player->name, 0, 1)) }}</span>
                    <span class="player-name">{{ $player->name }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</x-card>
</x-layouts.base>
