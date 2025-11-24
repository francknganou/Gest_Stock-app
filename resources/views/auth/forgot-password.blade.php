@extends('layouts.guest') {{-- ou layouts.app si tu n'as pas de layout invité --}}
@section('title','Mot de passe oublié')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-xl shadow p-6">
    <h1 class="text-xl font-semibold mb-3">Réinitialiser le mot de passe</h1>

    @if (session('status'))
        <div class="mb-4 text-green-700 bg-green-100 p-3 rounded">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Adresse email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                class="w-full border rounded px-3 py-2">
            @error('email') <p class="text-rose-600 text-sm">{{ $message }}</p> @enderror
        </div>
        <button class="bg-indigo-600 text-white px-4 py-2 rounded">Envoyer le lien</button>
    </form>
</div>
@endsection
