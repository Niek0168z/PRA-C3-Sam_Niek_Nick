<x-layouts.base>
<div>
    <h1>ADMIN</h1>
</div>
<h2>Wedstrijdschema maken</h2>
<p>Elk team speelt één keer tegen elk ander team. Een bestaand schema wordt vervangen, zolang er nog geen uitslagen of gokken zijn.</p>
<form action="{{ route('schedule.store') }}" method="POST">
    @csrf
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    <label for="starts_at">Start van ronde 1</label><br>
    <input type="datetime-local" name="starts_at" id="starts_at" value="{{ old('starts_at') }}"><br>
    <button type="submit">Wedstrijdschema maken</button>
</form>
</x-layouts.base>
