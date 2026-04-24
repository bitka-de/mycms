<section class="bg-gray-900 text-white">
  <div class="container mx-auto px-4 py-20 grid md:grid-cols-2 gap-12 items-center">

    <!-- LEFT: Text -->
    <div>

      <h1 class="text-4xl md:text-5xl font-bold mb-6 leading-tight">
        {!! $headline !!}
      </h1>

      <p class="text-gray-300 mb-8 text-lg text-beauty">
        {!! $text !!}
      </p>

      <!-- Buttons -->
      <div class="flex gap-4">
        <x-ui.button variant="primary" href="#">Demo ansehen</x-ui.button>
        <x-ui.button variant="outline" href="#">Mehr erfahren</x-ui.button>
      </div>

    </div>

    <!-- RIGHT: Visual -->
    <div class="flex justify-center">
      <img
        src="{{ $image }}"
        alt="{{ $alt }}"
        class="rounded-2xl shadow-lg" />
    </div>

  </div>
</section>