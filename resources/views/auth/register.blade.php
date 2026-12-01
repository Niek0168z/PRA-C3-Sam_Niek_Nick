<form action="{{ route('register') }}" method="POST">
@csrf
<label for="name">Naam: </label>
<input type="text" name="name">
<br>
<label for="email">Email: </label>
<input type="email" name="email">
<br>
<label for="password">Wachtwoord: </label>
<input type="password" name="password">
<br>
<label for="password_confirmation">Wachtwoord herhalen: </label>
<input type="password" name="password_confirmation">
<br>
<input type="submit" value="register">
</form>
