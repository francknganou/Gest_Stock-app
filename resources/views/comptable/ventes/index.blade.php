@extends('layouts.app_modern')
@section('breadcrumb','Comptable')

@section('title', 'Comptabilité - Ventes')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex items-end justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Comptabilité — Ventes</h1>
            <p class="text-gray-500 text-sm">Vue lecture seule de toutes les boutiques et utilisateurs.</p>
        </div>

        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Boutique</label>
                <select name="boutique_id" class="border rounded-lg px-3 py-2 text-sm min-w-[180px]">
                    <option value="">Toutes</option>
                    @foreach($boutiques ?? [] as $b)
                        <option value="{{ $b->id }}" @selected(request('boutique_id')==$b->id)>{{ $b->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur</label>
                <select name="user_id" class="border rounded-lg px-3 py-2 text-sm min-w-[180px]">
                    <option value="">Tous</option>
                    @foreach($users ?? [] as $u)
                        <option value="{{ $u->id }}" @selected(request('user_id')==$u->id)>{{ $u->name }} ({{ $u->role }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Du</label>
                <input type="date" name="from" value="{{ request('from') }}"
                    class="border rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Au</label>
                <input type="date" name="to" value="{{ request('to') }}"
                    class="border rounded-lg px-3 py-2 text-sm">
            </div>

            <button class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-2 rounded-lg">Filtrer</button>
            <a href="{{ route('comptable.ventes.index') }}" class="text-sm px-3 py-2 rounded-lg border">
                Réinitialiser
            </a>
        </form>
    </div>

    {{-- Cartes d’agrégats --}}
    <div class="grid md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-2xl shadow p-4">
            <div class="text-xs text-gray-500">Total TTC</div>
            <div class="text-2xl font-semibold">
                {{ number_format($total ?? 0, 2, ',', ' ') }}
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow p-4">
            <div class="text-xs text-gray-500">Quantités vendues</div>
            <div class="text-2xl font-semibold">
                {{ $quantites ?? 0 }}
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow p-4">
            <div class="text-xs text-gray-500">Ventes (période)</div>
            <div class="text-2xl font-semibold">
                {{ ($ventes?->total() ?? 0) }}
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-2xl shadow p-4">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left text-gray-500 border-b">
                    <tr>
                        <th class="py-2 pr-4">Date</th>
                        <th class="py-2 pr-4">Boutique</th>
                        <th class="py-2 pr-4">Utilisateur</th>
                        <th class="py-2 pr-4 text-right">Total TTC</th>
                        <th class="py-2 pr-4 text-right"># Lignes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ventes as $v)
                        <tr class="border-b last:border-0">
                            <td class="py-2 pr-4 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($v->date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2 pr-4">{{ $v->boutique->nom ?? '—' }}</td>
                            <td class="py-2 pr-4">{{ $v->user->name ?? '—' }} ({{ $v->user->role ?? '—' }})</td>
                            <td class="py-2 pr-4 text-right font-semibold">
                                {{ number_format($v->total_ttc, 2, ',', ' ') }}
                            </td>
                            <td class="py-2 pr-4 text-right">
                                {{ $v->lignes->count() }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-gray-500">Aucune vente trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $ventes->links() }}
        </div>
    </div>
</div>
@endsection
