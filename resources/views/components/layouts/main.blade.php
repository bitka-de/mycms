<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ isset($title) ? $title : (config('app.name', 'Laravel')) }}</title>
  @isset($description)
    <meta name="description" content="{{ $description }}">
  @endisset

  <!-- Styles / Scripts -->
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif
</head>

<body class="antialiased">
  <x-main.header />
  {{ $slot }}
  <x-main.footer />
</body>

</html>
