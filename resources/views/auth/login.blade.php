<x-layouts.base>
<h1>Inloggen</h1>
<form action="{{ route('login') }}" method="POST">
    @csrf
        @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    <label for="email">E-mail</label><br>
    <input type="email" name="email" id="email" value="{{ old('email') }}"><br>
    <label for="password">Wachtwoord</label><br>
    <input type="password" name="password" id="password"><br>
    <input type="checkbox" name="remember" id="remember">
    <label for="remember">Onthoud mij</label><br>
    <button type="submit">Inloggen</button>
</form>
</x-layouts.base>
