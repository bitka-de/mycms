<x-layouts.blank>
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4">
  <div class="w-full max-w-sm bg-white rounded-xl shadow p-8 border border-gray-100">
    <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Login</h2>
    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf
      <div>
        <label for="email" class="block text-gray-700 mb-1">E-Mail</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border border-gray-300 focus:border-blue-400 focus:ring-1 focus:ring-blue-100 rounded px-3 py-2 bg-gray-50 text-gray-900 outline-none transition">
      </div>
      <div>
        <label for="password" class="block text-gray-700 mb-1">Passwort</label>
        <input id="password" type="password" name="password" required class="w-full border border-gray-300 focus:border-blue-400 focus:ring-1 focus:ring-blue-100 rounded px-3 py-2 bg-gray-50 text-gray-900 outline-none transition">
      </div>
      <div class="flex items-center">
        <input type="checkbox" name="remember" id="remember" class="mr-2 accent-blue-500">
        <label for="remember" class="text-gray-600">Angemeldet bleiben</label>
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded transition">Login</button>
    </form>
  </div>
</div>
</x-layouts.blank>
