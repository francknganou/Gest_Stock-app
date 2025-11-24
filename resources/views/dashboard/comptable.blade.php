@extends('layouts.app')
@section('title', 'Tableau de bord comptable')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <div class="flex items-end justify-between gap-4">
        <div>
        <h1 class="text-2xl font-semibold">Bilan hebdomadaire</h1>
        <p class="text-sm text-slate-500">Du {{ $start->format('d/m/Y') }} au {{ $end->format('d/m/Y') }}</p>
        </div>
        <form method="GET" class="flex items-end gap-3">
        <div>
            <label class="block text-sm mb-1">Semaine</label>
            <input type="week" name="week" value="{{ $week }}" class="border rounded px-3 py-2 text-sm">
        </div>
        <button class="px-3 py-2 bg-indigo-600 text-white rounded text-sm">Filtrer</button>
        <a class="px-3 py-2 border rounded text-sm" href="{{ route('mouvements.index') }}">Voir tous les mouvements</a>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Total entrées (incl. retours)</div>
            <div class="text-2xl font-bold">{{ $totalEntrees }}</div>
        </div>
            <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Total sorties</div>
            <div class="text-2xl font-bold">{{ $totalSorties }}</div>
        </div>
            <div class="bg-white border rounded p-4">
            <div class="text-sm text-slate-500">Solde global</div>
            <div class="text-2xl font-bold">{{ $totalEntrees - $totalSorties }}</div>
        </div>
    </div>
    <div class="bg-white border rounded">
        <div class="p-3 border-b font-medium">Bilan par utilisateur</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left">
                <tr>
                    <th class="p-2">Utilisateur</th>
                    <th class="p-2">Rôle</th>
                    <th class="p-2 text-right">Entrées</th>
                    <th class="p-2 text-right">Sorties</th>
                    <th class="p-2 text-right">Solde</th>
                </tr>
                </thead>
                <tbody>
                @forelse($rows as $r)
                    <tr class="border-t">
                        <td class="p-2">{{ $r->name ?? '—' }}</td>
                        <td class="p-2 uppercase text-xs">{{ $r->role ?? '—' }}</td>
                        <td class="p-2 text-right">{{ $r->q_entree }}</td>
                        <td class="p-2 text-right">{{ $r->q_sortie }}</td>
                        <td class="p-2 text-right font-semibold">{{ $r->q_entree - $r->q_sortie }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-slate-500">Aucune donnée.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white border rounded">
        <div class="p-3 border-b font-medium">Derniers mouvements</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left">
                <tr>
                    <th class="p-2">Date</th>
                    <th class="p-2">Utilisateur</th>
                    <th class="p-2">Type</th>
                    <th class="p-2">Article</th>
                    <th class="p-2">Boutique</th>
                    <th class="p-2">Magasin</th>
                    <th class="p-2 text-right">Qté</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recents as $m)
                    <tr class="border-t">
                        <td class="p-2 whitespace-nowrap">{{ \Carbon\Carbon::parse($m->date)->format('d/m/Y H:i') }}</td>
                        <td class="p-2">{{ $m->user->name ?? '—' }}</td>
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
                    <tr>
                        <td colspan="7" class="p-4 text-center text-slate-500">Aucun mouvement.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
