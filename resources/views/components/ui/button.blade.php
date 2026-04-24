@props([
    'variant' => 'primary',
    'href' => null,
])

@php
$base = 'inline-flex items-center justify-center px-5 py-2.5 rounded-xl font-semibold transition focus:outline-none';

$variants = [
    'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
    'secondary' => 'bg-gray-200 text-gray-900 hover:bg-gray-300',
    'outline' => 'border border-gray-400 text-white hover:border-white',
    'danger' => 'bg-red-600 text-white hover:bg-red-700',
];

$classes = $base . ' ' . ($variants[$variant] ?? $variants['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif