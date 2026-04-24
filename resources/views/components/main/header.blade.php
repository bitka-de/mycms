<nav class="bg-gray-900/10">
  <div class="container mx-auto px-4">
    <div class="flex justify-between items-center h-16">
      
      <!-- Logo -->
      <div class="text-lg font-semibold">
        {{ config('app.name', 'Laravel') }}
      </div>

      <!-- Links -->
      <div class="hidden md:flex space-x-6">
        <a href="#">Home</a>
        <a href="#">About</a>
        <a href="#">Contact</a>
      </div>

      <!-- Mobile Button -->
      <div class="md:hidden">
        <button class="focus:outline-none">
          ☰
        </button>
      </div>

    </div>
  </div>
</nav>