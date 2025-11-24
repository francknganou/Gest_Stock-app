@extends('layouts.app_modern')

@section('title','Dashboard • ROBSPORT')
@section('breadcrumb','Dashboard')

@section('content')
    <div class="px-6 py-4">
        {{-- Filtres éventuels ici --}}

        {{-- KPI ROW --}}
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
            @php
                $kpiCards = [
                    ['key'=>'inventories','label'=>'Inventaires'],
                    ['key'=>'trackedArticles','label'=>'Articles suivis'],
                    ['key'=>'entriesWeek','label'=>"Entrées (semaine)"],
                    ['key'=>'exitsWeek','label'=>"Sorties (semaine)"],
                    ['key'=>'stockTotal','label'=>'Stock actuel (total)'],
                ];
            @endphp

            @foreach($kpiCards as $card)
            <div class="bg-white rounded-xl shadow p-4">
                <div class="text-sm text-gray-500">{{ $card['label'] }}</div>
                <div class="mt-2 text-3xl font-semibold">
                    <span class="kpi-value" data-kpi="{{ $card['key'] }}">—</span>
                </div>
            </div>
            @endforeach
        </div>

        {{-- CHARTS + TOP 10 --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-xl shadow p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold">Flux hebdomadaires</h3>
                        <span class="text-xs text-gray-400">Entrées vs Sorties</span>
                    </div>
                    <canvas id="weeklyFlux" class="w-full" style="height: 220px;"></canvas>
                </div>

                <div class="bg-white rounded-xl shadow p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h3 class="font-semibold">Inventaires en %</h3>
                        <span class="text-xs text-gray-400">Répartition</span>
                    </div>
                    <canvas id="inventoryPie" class="w-full" style="height: 220px;"></canvas>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow p-4 h-full">
                    <h3 class="font-semibold mb-3">Top 10 articles vendus (%)</h3>
                    <ul id="top10List" class="space-y-2">
                        {{-- rempli en JS : ordre croissant --}}
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    @vite(['resources/js/dashboard_metrics.js'])

@endsection
