@props(['title', 'value', 'icon'])

<div class="bg-white rounded shadow p-4 text-center">
    <div class="text-4xl mb-2">{{ $icon }}</div>
    <h3 class="text-lg font-semibold text-gray-700">{{ $title }}</h3>
    <p class="text-2xl font-bold text-indigo-600">{{ $value }}</p>
</div>