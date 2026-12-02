<x-layouts.base>
<h1>Registreren</h1>
<form action="{{ route('register') }}" method="POST">
    @csrf
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    <label for="name">Naam</label><br>
    <input type="text" name="name" id="name" value="{{ old('name') }}"><br>
    <label for="email">E-mail</label><br>
    <input type="email" name="email" id="email" value="{{ old('email') }}"><br>
    <label for="password">Wachtwoord</label><br>
    <input type="password" name="password" id="password"><br>
    <label for="password_confirmation">Wachtwoord herhalen</label><br>
    <input type="password" name="password_confirmation" id="password_confirmation"><br>
    <button type="submit">Registreren</button>
</form>
</x-layouts.base>
