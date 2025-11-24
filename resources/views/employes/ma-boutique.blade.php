@extends('layouts.app_modern')
@section('breadcrumb','Ma boutique')

@section('title','Ma boutique')

@section('content')
<div class="max-w-3xl mx-auto space-y-4">

    {{-- message flash éventuel --}}
    @if(session('success'))
        <div class="mb-3 rounded-lg bg-green-50 text-green-800 px-4 py-2">
        {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow p-5">
        <h1 class="text-2xl font-semibold mb-3">Ma boutique</h1>

        @if(isset($employe) && $employe && isset($boutique) && $boutique)
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
            <dt class="text-sm text-gray-500">Nom de la boutique</dt>
            <dd class="font-medium">{{ $boutique->nom }}</dd>
            </div>
            <div>
            <dt class="text-sm text-gray-500">Localisation</dt>
            <dd class="font-medium">{{ $boutique->localisation ?? '—' }}</dd>
            </div>
            <div>
            <dt class="text-sm text-gray-500">Employé</dt>
            <dd class="font-medium">{{ $employe->nom }}</dd>
            </div>
            <div>
            <dt class="text-sm text-gray-500">Affecté depuis</dt>
            <dd class="font-medium">{{ optional($employe->created_at)->format('d/m/Y') }}</dd>
            </div>
        </dl>

        <div class="mt-5 flex items-center gap-2">
            @if(\Illuminate\Support\Facades\Route::has('employe.mouvements'))
            <a href="{{ route('employe.mouvements') }}"
                class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg">
                Voir mes mouvements
            </a>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('employe.mouvements.create'))
            <a href="{{ route('employe.mouvements.create') }}"
                class="px-4 py-2 border rounded-lg">
                Enregistrer un mouvement
            </a>
            @endif
        </div>

        @elseif(isset($employe) && $employe && empty($boutique))
        <div class="rounded-lg bg-yellow-50 text-yellow-800 px-4 py-3">
            Vous n’êtes pas encore affecté à une boutique.
            <br>
            Merci de contacter l’administrateur pour l’affectation.
        </div>
        @else
        <div class="rounded-lg bg-rose-50 text-rose-800 px-4 py-3">
            Compte employé introuvable. Contactez l’administrateur.
        </div>
        @endif
    </div>
</div>
@endsection
