<x-layouts.base :title="'Spelers van '.$team->name">
<a href="{{ route('teams.index') }}" class="back-link">← Terug naar teams</a>
<x-page-title :title="'Spelers van '.$team->name" />

<div class="players-columns">
    <x-card>
        <h2 class="small-heading">Huidige spelers</h2>
        @if ($players->isEmpty())
            <p class="text-muted">Dit team heeft nog geen spelers.</p>
        @else
            <ul class="player-list">
                @foreach ($players as $player)
                    <li class="player-item">
                        <span class="player-avatar">{{ strtoupper(mb_substr($player->name, 0, 1)) }}</span>
                        <span class="player-name">{{ $player->name }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-card>

    <x-card>
        <h2 class="small-heading">Speler toevoegen</h2>
        <form action="{{ route('teams.players.store', $team) }}" method="POST" class="form">
            @csrf
            <x-errors />
            <x-field label="Naam speler" name="name" />
            <div class="form-buttons form-buttons-right">
                <x-button>Opslaan</x-button>
            </div>
        </form>
    </x-card>
</div>
</x-layouts.base>
