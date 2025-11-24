@extends('layouts.guest')
@section('title','Nouveau mot de passe')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-semibold mb-3">Définir un nouveau mot de passe</h1>

    <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ request()->route('token') }}">
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
            @error('email') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Nouveau mot de passe</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
            @error('password') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" required class="w-full border rounded px-3 py-2">
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Mettre à jour</button>
    </form>
</div>
@endsection
