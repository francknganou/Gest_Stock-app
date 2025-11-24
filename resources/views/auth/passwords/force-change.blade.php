{{-- resources/views/auth/passwords/force-change.blade.php --}}
@extends('layouts.guest') {{-- ou layouts.app si tu veux, mais “guest” conseillé --}}
@section('title', 'Changer mon mot de passe')

@section('content')
<div class="max-w-md mx-auto bg-white rounded shadow p-6">
    <h1 class="text-lg font-semibold mb-4">Définir un nouveau mot de passe</h1>
    <x-auth-validation-errors class="mb-4" :errors="$errors" />

    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm mb-1">Nouveau mot de passe</label>
            <input type="password" name="password" class="border rounded w-full px-3 py-2" required>
        </div>

        <div>
            <label class="block text-sm mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="border rounded w-full px-3 py-2" required>
        </div>

        <button class="px-4 py-2 bg-indigo-600 text-white rounded">Enregistrer</button>
    </form>
</div>
@endsection
