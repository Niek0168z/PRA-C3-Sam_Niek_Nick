<x-layouts.base title="Beheer">
<x-page-title title="Beheer" subtitle="Alleen zichtbaar voor administrators." />

<div class="admin-cards">
    <x-errors />

    <x-card>
        <h2 class="card-title">Aantal velden</h2>
        <p class="text-muted card-description">Maak het wedstrijdschema opnieuw om het nieuwe aantal velden te gebruiken.</p>
        <form action="{{ route('competition-settings.update') }}" method="POST" class="form">
            @csrf
            @method('PUT')
            <div class="form-field">
                <label for="fields_count" class="form-label">Aantal velden</label>
                <input type="number" name="fields_count" id="fields_count" min="1" max="1000" value="{{ old('fields_count', $fieldsCount) }}" class="form-input">
            </div>
            <div class="form-buttons">
                <x-button>Opslaan</x-button>
            </div>
        </form>
    </x-card>

    <x-card>
        <h2 class="card-title">Wedstrijdschema maken</h2>
        <p class="text-muted card-description">
            Elk team speelt één keer tegen elk ander team. Een bestaand schema wordt vervangen, zolang er nog geen uitslagen of gokken zijn.
        </p>
        <form action="{{ route('schedule.store') }}" method="POST" class="form">
            @csrf
            <x-field label="Start van ronde 1" name="starts_at" type="datetime-local" />
            <div class="form-buttons">
                <x-button>Wedstrijdschema maken</x-button>
            </div>
        </form>
    </x-card>
</div>
</x-layouts.base>
