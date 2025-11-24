@extends('layouts.guest')
@section('title','Connexion')

@section('content')
<div class="card p-6 space-y-6">
    <div class="text-center space-y-2">
        <img src="{{ asset('images/imes-logo.svg') }}" alt="Logo" class="mx-auto h-12 w-auto" onerror="this.style.display='none'">
        <h1 class="text-xl font-semibold">Connexion</h1>
    </div>

    @if ($errors->any())
        <div class="bg-rose-50 text-rose-700 text-sm rounded p-3">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        {{-- Sélecteur de rôle (indice de rôle attendu) --}}
        <div>
        <label class="block text-sm font-medium mb-1">Type d’utilisateur</label>
        <select name="role_hint" class="inp">
            <option value="admin" {{ old('role_hint')==='admin'?'selected':'' }}>Admin</option>
            <option value="employe" {{ old('role_hint')==='employe'?'selected':'' }}>Employé</option>
            <option value="comptable" {{ old('role_hint')==='comptable'?'selected':'' }}>Comptable</option>
        </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input class="inp" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Mot de passe</label>
            <input class="inp" type="password" name="password" required autocomplete="current-password">
        </div>

        <div class="flex items-center justify-between">
        <label class="text-sm inline-flex items-center gap-2">
            <input type="checkbox" name="remember" class="rounded border-slate-300">
            Se souvenir de moi
        </label>
        @if (Route::has('password.request'))
            <a class="text-sm text-indigo-600 hover:underline" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        @endif
        </div>

        <button class="btn btn-primary w-full" type="submit">Se connecter</button>
    </form>

    @if (Route::has('register'))
        <p class="text-center text-sm">
        Pas encore de compte ?
        <a class="text-indigo-600 hover:underline" href="{{ route('register') }}">Créer un compte</a>
        </p>
    @endif
</div>
@endsection
