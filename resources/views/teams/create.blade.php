<x-layouts.base title="Nieuw team">
<div class="team-create-page">
    <x-page-title title="Team aanmaken" subtitle="Je wordt de coach van dit team." />
    <x-card>
        <form action="{{ route('teams.store') }}" method="POST" class="form">
            @csrf
            <x-errors />
            <x-field label="Teamnaam" name="name" placeholder="Bijvoorbeeld: FC De Blauwe Brigade" />
            <div class="form-buttons">
                <a href="{{ route('teams.index') }}" class="back-link">← Terug naar teams</a>
                <x-button>Opslaan</x-button>
            </div>
        </form>
    </x-card>
</div>
</x-layouts.base>
