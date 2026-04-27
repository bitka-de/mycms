<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ isset($title) ? $title : (config('app.name', 'Laravel')) }}</title>
  <meta name="robots" content="noindex, nofollow">

  <!-- Styles / Scripts -->
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
</head>

<body class="antialiased">
<header style="background: #23282d; padding: 0 20px; height: 46px; display: flex; align-items: center; color: #fff; box-shadow: 0 1px 0 #c3c4c7;">
  <div style="display: flex; align-items: center; height: 100%;">
    <a href="{{ url('/admin') }}" style="color: #fff; text-decoration: none; font-weight: bold; font-size: 20px; margin-right: 30px;">
      <span style="display: inline-block; vertical-align: middle; margin-right: 8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="#fff"><circle cx="12" cy="12" r="10" stroke="#fff" stroke-width="2" fill="none"/><text x="7" y="17" font-size="12" fill="#fff" font-family="Arial" font-weight="bold">A</text></svg>
      </span>
      Admin
    </a>
    <nav style="display: flex; gap: 20px;">
      <a href="{{ url('/admin/posts') }}" style="color: #fff; text-decoration: none;">Beiträge</a>
      <a href="{{ url('/admin/pages') }}" style="color: #fff; text-decoration: none;">Seiten</a>
      <a href="{{ url('/admin/media') }}" style="color: #fff; text-decoration: none;">Medien</a>
      <a href="{{ url('/admin/users') }}" style="color: #fff; text-decoration: none;">Benutzer</a>
    </nav>
  </div>
  <div style="margin-left: auto; position: relative;">
    <div id="user-dropdown-toggle" style="cursor: pointer; display: flex; align-items: center; gap: 8px; padding: 6px 12px; border-radius: 4px; background: rgba(255,255,255,0.05);">
      <span>{{ Auth::user()->name ?? 'Admin' }}</span>
      <svg width="16" height="16" fill="#fff" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.084l3.71-3.854a.75.75 0 111.08 1.04l-4.24 4.4a.75.75 0 01-1.08 0l-4.24-4.4a.75.75 0 01.02-1.06z" clip-rule="evenodd"/></svg>
    </div>
    <div id="user-dropdown-menu" style="display: none; position: absolute; right: 0; top: 40px; background: #23282d; border: 1px solid #444; border-radius: 4px; min-width: 140px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); z-index: 100;">
      <a href="{{ route('logout') }}" style="display: block; padding: 10px 16px; color: #fff; text-decoration: none; border-bottom: 1px solid #333;"
         onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Abmelden</a>
      <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
      </form>
    </div>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const toggle = document.getElementById('user-dropdown-toggle');
        const menu = document.getElementById('user-dropdown-menu');
        let open = false;

        toggle.addEventListener('click', function (e) {
          open = !open;
          menu.style.display = open ? 'block' : 'none';
        });

        document.addEventListener('click', function (e) {
          if (!toggle.contains(e.target) && !menu.contains(e.target)) {
            menu.style.display = 'none';
            open = false;
          }
        });
      });
    </script>
  </div>
</header>
{{ $slot }}

</body>

</html>
