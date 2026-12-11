<x-layouts.base title="Competitiestand">
@php
    $standingList = collect($standings)->values();
    $myTeam = auth()->check() ? auth()->user()->team : null;
    $myPosition = $myTeam ? $standingList->search(fn ($standing) => $standing['team']->id === $myTeam->id) : false;
    $myStanding = $myPosition !== false ? $standingList[$myPosition] : null;
    $topGoals = $standingList->sortByDesc('goals_for')->take(10)->values();
@endphp

<x-page-title title="Competitiestand" subtitle="Elk team speelt tegen elk ander team." />

<div class="home-layout">
    <aside class="home-sidebar">
        <x-card>
            <h2 class="small-heading">Mijn team</h2>
            @auth
                @if ($myTeam)
                    <div class="team-summary">
                        <x-logo size="medium" />
                        <div class="team-summary-text">
                            <p class="team-summary-name text-truncate">{{ $myTeam->name }}</p>
                            @if ($myStanding)
                                <p class="text-muted">Plek {{ $myPosition + 1 }} · {{ $myStanding['points'] }} punten</p>
                            @endif
                        </div>
                    </div>
                    <div class="card-buttons">
                        <x-button :href="route('teams.players.create', $myTeam)" variant="secondary" class="button-full-width">Spelers beheren</x-button>
                    </div>
                @else
                    <p class="text-muted">Je hebt nog geen team.</p>
                    <div class="card-buttons">
                        <x-button :href="route('teams.create')" class="button-full-width">Team aanmaken</x-button>
                    </div>
                @endif
            @else
                <p class="text-muted">Log in om je team te zien of een team aan te maken.</p>
                <div class="card-buttons">
                    <x-button :href="route('login')" class="button-full-width">Inloggen</x-button>
                </div>
            @endauth
        </x-card>

        <x-card>
            <h2 class="small-heading">Top 10 doelpunten</h2>
            <ol class="top-scorers-list">
                @forelse ($topGoals as $standing)
                    <li class="top-scorers-row">
                        <span class="top-scorers-team">
                            <span class="top-scorers-position">{{ $loop->iteration }}</span>
                            <span class="text-truncate">{{ $standing['team']->name }}</span>
                        </span>
                        <span class="highlight-number">{{ $standing['goals_for'] }}</span>
                    </li>
                @empty
                    <li class="text-muted">Nog geen teams.</li>
                @endforelse
            </ol>
        </x-card>
    </aside>

    <x-card class="card-no-padding">
        <x-standings-table :standings="$standingList" :highlight="$myTeam?->id" />
    </x-card>
</div>
</x-layouts.base>
