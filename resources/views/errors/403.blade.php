@extends('layouts.app_modern')

@section('title', 'Accès refusé')

@section('content')
<div style="text-align: center; padding: 4rem;">
    <h1 style="font-size: 3rem; color: #e3342f;">403 - Accès refusé 🔒</h1>
    <p style="font-size: 1.2rem;">Désolé, vous n’avez pas les permissions nécessaires pour accéder à cette page.</p>
    <a href="{{ url()->previous() }}" style="margin-top: 2rem; display: inline-block; padding: 0.5rem 1rem; background-color: #3490dc; color: white; border-radius: 5px;">⏪ Retour</a>
</div>
@endsection