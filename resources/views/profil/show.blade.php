@extends('layouts.app_modern')
@section('title', 'Mon Profil')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Mon Profil</h1>

    @php($u = auth()->user())

<div class="card-soft p-4 mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-auto">
            <img
                src="{{ ($u && !empty($u->avatar_url)) ? $u->avatar_url : asset('images/avatar-default.png') }}"
                class="rounded-circle"
                width="88" height="88" alt="Avatar">
            </div>

            <div class="col">
            <div>
                <strong>Nom :</strong> 
                {{ optional($u)->name }}
            </div>
            <div>
                <strong>Rôle :</strong> 
                {{ $u ? ucfirst(str_replace('_',' ', $u->role)) : '' }}
            </div>
            <div>
                <strong>Email :</strong> 
                {{ optional($u)->email }}
            </div>
            <div>
                <strong>Date d’inscription :</strong> 
                {{ optional(optional($u)->created_at)->format('d/m/Y') }}
            </div>
        </div>

        <div class="col-12 col-md-5">
            <form action="{{ route('profil.avatar.update') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                @csrf
                <input type="file" name="avatar" accept="image/*" class="form-control" required>
                <button class="btn btn-blue" type="submit">Mettre à jour</button>
            </form>
            @error('avatar')
                <div class="text-danger small mt-2">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

</div>
@endsection
