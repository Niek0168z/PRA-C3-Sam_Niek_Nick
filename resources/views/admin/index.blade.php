<x-layouts.base>
<div>
    <h1>ADMIN</h1>
</div>
@if (session('status'))
    <p>{{ session('status') }}</p>
@endif
@if ($errors->any())
<ul>
    @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
</ul>
@endif
<h2>Aantal velden</h2>
<p>Maak het wedstrijdschema opnieuw om het nieuwe aantal velden te gebruiken.</p>
<form action="{{ route('competition-settings.update') }}" method="POST">
    @csrf
    @method('PUT')
    <label for="fields_count">Aantal velden</label><br>
    <input type="number" name="fields_count" id="fields_count" min="1" max="1000" value="{{ old('fields_count', $fieldsCount) }}"><br>
    <button type="submit">Opslaan</button>
</form>
<h2>Wedstrijdschema maken</h2>
<p>Elk team speelt één keer tegen elk ander team. Een bestaand schema wordt vervangen, zolang er nog geen uitslagen of gokken zijn.</p>
<form action="{{ route('schedule.store') }}" method="POST">
    @csrf
    <label for="starts_at">Start van ronde 1</label><br>
    <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at') }}"><br>
    <button type="submit">Wedstrijdschema maken</button>
</form>
</x-layouts.base>
