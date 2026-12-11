<x-layouts.base title="Wedstrijden">
<x-page-title title="Wedstrijdschema" subtitle="Per ronde speelt elk team maximaal één wedstrijd." />

@forelse ($rounds as $roundNumber => $round)
    @if ($loop->first)
        <div class="round-tabs" role="tablist" id="round-tabs">
            @foreach ($rounds as $tabRoundNumber => $tabRound)
                <button type="button" role="tab" data-round="{{ $tabRoundNumber }}" class="round-tab">
                    Ronde {{ $tabRoundNumber }}
                </button>
            @endforeach
        </div>
    @endif

    <section class="round-panel" data-round="{{ $roundNumber }}">
        <h2 class="small-heading">Ronde {{ $roundNumber }}</h2>
        <x-card class="card-no-padding">
            <ul class="match-list">
                @foreach ($round['matches'] as $match)
                    @php
                        $teamsInMatch = $match->matchTeams->values();
                        $teamA = $teamsInMatch[0] ?? null;
                        $teamB = $teamsInMatch[1] ?? null;
                        $isPlayed = $teamA && $teamB && $teamA->goals !== null && $teamB->goals !== null;
                    @endphp
                    <li class="match-row">
                        <span class="match-date">{{ $match->scheduled_at->format('d-m-Y H:i') }}</span>
                        <span class="match-field">Veld {{ $match->field_number }}</span>
                        <span class="match-teams">{{ $match->matchTeams->pluck('team.name')->join(' - ') }}</span>
                        <span @class(['match-score', 'is-played' => $isPlayed])>
                            {{ $isPlayed ? $teamA->goals.' – '.$teamB->goals : '– : –' }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </x-card>

        @if ($round['teamsWithBye']->isNotEmpty())
            <p class="text-muted round-free-teams">Vrij: {{ $round['teamsWithBye']->pluck('name')->join(', ') }}</p>
        @endif
    </section>
@empty
    <x-card class="empty-message">Er is nog geen wedstrijdschema.</x-card>
@endforelse

<script>
    (() => {
        const roundTabs = [...document.querySelectorAll('.round-tab')];
        const roundPanels = [...document.querySelectorAll('.round-panel')];
        if (!roundTabs.length) return;

        // Toon één ronde, verberg de rest.
        const showRound = (roundNumber) => {
            roundPanels.forEach((panel) => {
                panel.hidden = panel.dataset.round !== roundNumber;
            });
            roundTabs.forEach((tab) => {
                const isActive = tab.dataset.round === roundNumber;
                tab.setAttribute('aria-selected', isActive);
                tab.classList.toggle('is-active', isActive);
            });
        };

        roundTabs.forEach((tab) => tab.addEventListener('click', () => showRound(tab.dataset.round)));
        showRound(roundTabs[0].dataset.round);
    })();
</script>
</x-layouts.base>
