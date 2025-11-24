@extends('layouts.app')
@section('title','Dashboard Comptable')
@section('header_title','Dashboard Comptable')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    {{-- La courbe Entrées/Sorties --}}
    <div class="bg-white rounded-2xl shadow p-4">
        <h2 class="text-lg font-semibold mb-3">Flux (14 derniers jours)</h2>
        <canvas id="chartFlux" height="120"></canvas>
    </div>

    {{-- Accès mouvements avec filtre utilisateur --}}
    <div class="bg-white rounded-2xl shadow p-4">
        <div class="flex items-end gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur</label>
                <form method="GET" action="{{ route('mouvements.index') }}" class="flex items-center gap-3">
                    <select name="user_id" class="border rounded-lg px-3 py-2 text-sm min-w-[220px]">
                        <option value="">Tous</option>
                        @foreach($users as $u)
                            <option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>
                                {{ $u->name }} ({{ $u->role }})
                            </option>
                        @endforeach
                    </select>
                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-2 rounded-lg">Voir mouvements</button>
                </form>
                <p class="text-xs text-slate-500 mt-2">
                    Astuce : sur la page des mouvements, l’export est désactivé pour les comptables.
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Chart.js CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('chartFlux').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($labels),
        datasets: [
            { label: 'Entrées', data: @json($entrees) },
            { label: 'Sorties', data: @json($sorties) }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
        }
    }
});
</script>
@endsection
