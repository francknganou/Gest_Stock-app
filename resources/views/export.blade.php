@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-10 px-4">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">📁 Export des données</h2>

    <div class="flex gap-4">
        <x-button href="{{ route('export.pdf') }}" label="Export PDF" icon="🧾" />
        <x-button href="{{ route('export.excel') }}" label="Export Excel" icon="📊" />
    </div>
</div>
@endsection