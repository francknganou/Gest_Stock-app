{{-- resources/views/auth/register_role.blade.php --}}
@extends('layouts.app')
@section('title','Inscription')
@section('content')
<div class="max-w-md mx-auto space-y-4">
    <h1 class="text-xl font-semibold">Créer un compte</h1>

    <form method="POST" action="{{ route('register.store') }}" class="space-y-3">
        @csrf

        <div>
            <label class="block text-sm">Nom</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
            @error('name') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2" required>
            @error('email') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm">Mot de passe</label>
            <input type="password" name="password" class="w-full border rounded p-2" required>
            @error('password') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm">Confirmer</label>
            <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block text-sm mb-1">Rôle</label>
            <div class="flex gap-4">
                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="admin" {{ old('role')==='admin'?'checked':'' }}> Admin
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="employe" {{ old('role')==='employe'?'checked':'' }}> Employé
                </label>
                <label class="flex items-center gap-2">
                    <input type="radio" name="role" value="comptable" {{ old('role')==='comptable'?'checked':'' }}> Comptable
                </label>
            </div>
            @error('role') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        {{-- Champ code admin affiché seulement si "admin" est choisi (JS léger facultatif) --}}
        <div id="adminCode" style="display: none;">
            <label class="block text-sm">Code administrateur (si déjà un admin existe)</label>
            <input type="text" name="admin_code" class="w-full border rounded p-2" value="{{ old('admin_code') }}">
            @error('admin_code') <p class="text-sm text-rose-600">{{ $message }}</p> @enderror
        </div>

        {{-- Message info pour employé/comptable --}}
        <div id="roleInfo" class="text-sm text-slate-600"></div>

        <div class="flex gap-2">
            <button class="px-4 py-2 bg-indigo-600 text-white rounded">S’inscrire</button>
            <a href="{{ route('login') }}" class="px-4 py-2 border rounded">Se connecter</a>
        </div>
    </form>
</div>

<script>
    const roleRadios = document.querySelectorAll('input[name="role"]');
    const adminCode = document.getElementById('adminCode');
    const roleInfo  = document.getElementById('roleInfo');

    function updateUI() {
    const val = [...roleRadios].find(r => r.checked)?.value;
    adminCode.style.display = (val === 'admin') ? 'block' : 'none';
    if (val === 'employe' || val === 'comptable') {
        roleInfo.textContent = 'Contactez votre administrateur afin de pourvoir avoir un compte !';
    } else {
        roleInfo.textContent = '';
    }
}
roleRadios.forEach(r => r.addEventListener('change', updateUI));
updateUI();
</script>
@endsection
