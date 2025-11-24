@extends('layouts.guest')
@section('title','Créer un compte')

@section('content')
<div class="card p-6 space-y-6">
    <div class="text-center space-y-2">
        <img src="{{ asset('images/imes-logo.svg') }}" alt="Logo" class="mx-auto h-12 w-auto" onerror="this.style.display='none'">
        <h1 class="text-xl font-semibold">Créer un compte</h1>
    </div>

    @if (session('info'))
        <div class="bg-amber-50 text-amber-800 text-sm rounded p-3">
            {{ session('info') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-rose-50 text-rose-700 text-sm rounded p-3">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4" id="reg-form">
        @csrf

        {{-- Rôle demandé --}}
        <div>
            <label class="block text-sm font-medium mb-1">Type d’utilisateur</label>
            <select name="role" id="role" class="inp">
                <option value="admin" {{ old('role')==='admin'?'selected':'' }}>Admin</option>
                <option value="employe" {{ old('role')==='employe'?'selected':'' }}>Employé</option>
                <option value="comptable" {{ old('role')==='comptable'?'selected':'' }}>Comptable</option>
                <option value="comptable secondaire" {{ old('role')==='comptable_secondaire'?'selected':'' }}>Comptable secondaire</option>
            </select>
            <p id="role-warning" class="mt-2 hidden text-amber-700 bg-amber-50 rounded p-2 text-sm">
                Veillez contacter votre administrateur pour pouvoir avoir un compte !
            </p>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Nom</label>
            <input class="inp" type="text" name="name" value="{{ old('name') }}" required autocomplete="name">
        </div>

        <div class="mt-3">
            <label class="block text-sm font-medium mb-1">Téléphone</label>
            <input name="phone" type="text" value="{{ old('phone') }}" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input class="inp" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <div>
                <label class="block text-sm font-medium mb-1">Mot de passe</label>
                <input class="inp" type="password" name="password" required autocomplete="new-password">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Confirmer</label>
                <input class="inp" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>
        </div>

        <button class="btn btn-primary w-full" type="submit">Créer le compte</button>
    </form>

    <p class="text-center text-sm">
        Déjà inscrit ? <a class="text-indigo-600 hover:underline" href="{{ route('login') }}">Se connecter</a>
    </p>
    </div>

    @push('head')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSel = document.getElementById('role');
        const warn    = document.getElementById('role-warning');
        const select = document.getElementById('regRole');
        const msg = document.getElementById('roleMsg');
        const form    = document.getElementById('reg-form');

        function toggleWarn() {
            const v = roleSel.value;
            const show = (v === 'employe' || v === 'comptable');
            warn.classList.toggle('hidden', !show);
        }
        roleSel.addEventListener('change', toggleWarn);
        toggleWarn();

        // Bloque côté client pour employé/comptable (sécurité finale côté serveur aussi)
        form.addEventListener('submit', function(e) {
            const v = roleSel.value;
            if (v === 'employe' || v === 'comptable') {
                e.preventDefault();
                warn.classList.remove('hidden');
                alert('Veillez contacter votre administrateur pour pouvoir avoir un compte !');
            }
        });
    });
</script>
@endpush
@endsection
