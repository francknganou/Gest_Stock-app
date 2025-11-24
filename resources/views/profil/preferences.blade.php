{{-- resources/views/profil/preferences.blade.php --}}
@extends('layouts.app_modern')

@section('content')
<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card-soft p-4">
        <h1 class="mb-4">{{ __('Preferences') }}</h1>

        <form method="POST" action="{{ route('profil.preferences.update') }}">
            @csrf

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('Language') }}</label>
                    <select name="langue" class="form-select">
                        <option value="fr" @selected(auth()->Français</option>
                        <option value="en" @selected(auth()->English</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">{{ __('Theme') }}</label>
                    <select name="theme" class="form-select">
                        <option value="light" @selected(auth()->{{ __('Light') }}</option>
                        <option value="dark"  @selected(auth()->{{ __('Dark') }}</option>
                    </select>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <a href="{{ route('profil.show') }}" class="btn btn-white">{{ __('Cancel') }}</a>
                <button type="submit" class="btn btn-blue">{{ __('Save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
