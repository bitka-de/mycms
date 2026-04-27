<form method="POST" action="{{ route('login') }}">
  @csrf

  <input
    type="email"
    name="email"
    placeholder="E-Mail"
    required
    autofocus>

  <input
    type="password"
    name="password"
    placeholder="Passwort"
    required>

  <label>
    <input type="checkbox" name="remember">
    Eingeloggt bleiben
  </label>

  <button type="submit">
    Einloggen
  </button>

  <a href="{{ route('password.request') }}">
    Passwort vergessen?
  </a>
</form>