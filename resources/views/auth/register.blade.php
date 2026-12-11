<x-layouts.base title="Registreren">
<div class="auth-page">
    <div class="auth-tabs">
        <a href="{{ route('login') }}" class="auth-tab">Inloggen</a>
        <span class="auth-tab is-active">Registreren</span>
    </div>
    <x-card>
        <h1 class="card-title">Account maken</h1>
        <form action="{{ route('register') }}" method="POST" class="form">
            @csrf
            <x-errors />
            <x-field label="Naam" name="name" autocomplete="name" />
            <x-field label="E-mail" name="email" type="email" autocomplete="email" />
            <x-field label="Wachtwoord" name="password" type="password" autocomplete="new-password" />
            <x-field label="Wachtwoord herhalen" name="password_confirmation" type="password" autocomplete="new-password" />
            <x-button class="button-full-width">Registreren</x-button>
        </form>
    </x-card>
</div>
</x-layouts.base>
