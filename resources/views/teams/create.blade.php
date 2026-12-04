<x-layouts.base>
<h1>Nieuw team</h1>
<form action="{{ route('teams.store') }}" method="POST">
    @csrf
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    <label for="name">Teamnaam</label><br>
    <input type="text" name="name" id="name" value="{{ old('name') }}"><br>
    <button type="submit">Opslaan</button>
</form>
<p><a href="{{ route('teams.index') }}">Terug naar teams</a></p>
</x-layouts.base>
