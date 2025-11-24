@extends('layouts.app') {{-- ou layouts.guest selon ton choix --}}
@section('title','Définir un nouveau mot de passe')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-semibold mb-4">Définir un nouveau mot de passe</h1>

    @if (session('status'))
        <div class="mb-3 text-green-700 bg-green-100 p-3 rounded">
            {{ session('status') }}
        </div>
    @endif

    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2" autofocus>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Enregistrer</button>
    </form>
</div>
@endsection

