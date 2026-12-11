<x-layouts.base title="Teams">
<x-page-title title="Alle teams" :subtitle="$teams->count().' '.($teams->count() === 1 ? 'team' : 'teams').' in de competitie'">
    @auth
        <x-button :href="route('teams.create')">Nieuw team</x-button>
    @endauth
</x-page-title>

@if ($teams->isEmpty())
    <x-card class="empty-message">Er zijn nog geen teams.</x-card>
@else
    <input type="search" id="team-search" placeholder="Zoek een team…" class="form-input team-search-input">

    <div id="team-grid" class="team-grid">
        @foreach ($teams as $team)
            <x-card class="team-card" data-name="{{ strtolower($team->name) }}">
                <div class="team-summary">
                    <x-logo size="medium" />
                    <div class="team-summary-text">
                        <p class="team-summary-name text-truncate">{{ $team->name }}</p>
                        <p class="text-muted text-truncate">Coach: {{ $team->coach->name }}</p>
                    </div>
                </div>
                <div class="team-card-goals">
                    <span class="text-muted">Doelpunten</span>
                    <span class="highlight-number">{{ $team->goals_scored ?? 0 }}</span>
                </div>
                <div class="team-card-buttons">
                    <x-button :href="route('teams.players.show', $team)" variant="secondary" size="small">Spelers</x-button>
                    @can('addPlayer', $team)
                        <x-button :href="route('teams.players.create', $team)" size="small">Spelers toevoegen</x-button>
                    @endcan
                </div>
            </x-card>
        @endforeach
    </div>

    <p id="team-empty" class="empty-message" hidden>Geen team gevonden.</p>

    <script>
        (() => {
            const searchInput = document.getElementById('team-search');
            const teamCards = [...document.querySelectorAll('.team-card')];
            const emptyMessage = document.getElementById('team-empty');

            // Verberg teams die niet bij de zoekterm passen.
            searchInput.addEventListener('input', () => {
                const searchText = searchInput.value.trim().toLowerCase();
                let visibleCount = 0;

                teamCards.forEach((card) => {
                    const isMatch = card.dataset.name.includes(searchText);
                    card.hidden = !isMatch;
                    if (isMatch) visibleCount++;
                });

                emptyMessage.hidden = visibleCount > 0;
            });
        })();
    </script>
@endif
</x-layouts.base>
