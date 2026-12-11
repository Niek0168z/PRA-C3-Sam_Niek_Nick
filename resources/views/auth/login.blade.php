<x-layouts.base title="Inloggen">
<div class="auth-page">
    <div class="auth-tabs">
        <span class="auth-tab is-active">Inloggen</span>
        <a href="{{ route('register') }}" class="auth-tab">Registreren</a>
    </div>
    <x-card>
        <h1 class="card-title">Welkom terug</h1>
        <form action="{{ route('login') }}" method="POST" class="form">
            @csrf
            <x-errors />
            <x-field label="E-mail" name="email" type="email" autocomplete="email" />
            <x-field label="Wachtwoord" name="password" type="password" autocomplete="current-password" />
            <label class="form-checkbox-label">
                <input type="checkbox" name="remember" id="remember" class="form-checkbox">
                Onthoud mij
            </label>
            <x-button class="button-full-width">Inloggen</x-button>
        </form>
    </x-card>
</div>
</x-layouts.base>
