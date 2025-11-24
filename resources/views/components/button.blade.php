{{-- resources/views/components/button.blade.php --}}
@props([
    'href' => null,       // devient optionnel
    'label' => '',        // texte affiché si pas de slot
    'icon' => null,       // optionnel
    'type' => 'button',   // utile pour <button>
])

@php
$classes = 'inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @isset($icon)<span class="mr-2">{{ $icon }}</span>@endisset
        {{ $label ?: $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @isset($icon)<span class="mr-2">{{ $icon }}</span>@endisset
        {{ $label ?: $slot }}
    </button>
@endif
