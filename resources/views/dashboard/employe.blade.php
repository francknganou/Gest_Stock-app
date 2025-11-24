@extends('layouts.app')
@section('title', 'Mon tableau de bord')
@section('header_title', 'Mon tableau de bord ')
@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex items-end justify-between gap-4">
        <div>
        <h1 class="text-2xl font-semibold">Mon activité</h1>
        <p class="text-sm text-slate-500">Vos mouvements en boutiques et magasins.</p>
        </div>
        <form method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label class="block text-sm mb-1">Semaine</label>
                <input type="week" name="week" value="{{ request('week', now()->format('o-\WW')) }}"
                    class="border rounded px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm mb-1">Type</label>
                <select name="type" class="border rounded px-3 py-2 text-sm">
                    <option value="">Tous</option>
                    <option value="entree" @selected(request('type')==='entree')>Entrée</option>
                    <option value="sortie" @selected(request('type')==='sortie')>Sortie</option>
                    <option value="retour" @selected(request('type')==='retour')>Retour</option>
                </select>
            </div>
            <button class="px-3 py-2 bg-indigo-600 text-white rounded text-sm">Filtrer</button>
        </form>
    </div>
    @php
        $entrees = $stats['entrees'] ?? 0;
        $sorties = $stats['sorties'] ?? 0;
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Entrées (incl. retours)</div>
            <div class="text-2xl font-bold">{{ number_format($entrees, 0, ',', ' ') }}</div>
        </div>
            <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Sorties</div>
            <div class="text-2xl font-bold">{{ number_format($sorties, 0, ',', ' ') }}</div>
        </div>
            <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Solde</div>
            <div class="text-2xl font-bold">{{ number_format($entrees - $sorties, 0, ',', ' ') }}</div>
        </div>
    </div>

    <div class="bg-white border rounded">
        <div class="p-3 border-b font-medium">Derniers mouvements</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left">
                <tr>
                    <th class="p-2">Date</th>
                    <th class="p-2">Type</th>
                    <th class="p-2">Article</th>
                    <th class="p-2">Boutique</th>
                    <th class="p-2">Magasin</th>
                    <th class="p-2 text-right">Qté</th>
                </tr>
                </thead>
                <tbody>
                @forelse($mouvements as $m)
                    <tr class="border-t">
                        <td class="p-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y H:i') }}</td>
                        <td class="p-2">
                            <span class="px-2 py-1 rounded text-xs
                            {{ $m->type==='entree' || $m->type==='retour' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ ucfirst($m->type) }}
                            </span>
                        </td>
                        <td class="p-2">{{ $m->article->nom ?? $m->article->designation ?? '—' }}</td>
                        <td class="p-2">{{ $m->boutique->nom ?? '—' }}</td>
                        <td class="p-2">{{ $m->magasin->nom ?? '—' }}</td>
                        <td class="p-2 text-right font-semibold">{{ $m->quantite }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate-500">Aucun mouvement.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="p-3">
                {{ $mouvements->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
