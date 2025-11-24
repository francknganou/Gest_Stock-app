@extends('layouts.app_modern')
@section('title','Gestion Boutiques')
@section('breadcrumb','Gestion Boutiques')

@section('content')
<div class="row g-3">
    <div class="col-12 col-lg-3">
        <div class="card-soft p-3 h-100">
            <div class="fw-semibold mb-2">Boutiques</div>
            <div class="list-group">
                @foreach($boutiques as $b)
                <a href="{{ route('mgmt.boutiques.show',$b) }}"
                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <span>{{ $b->nom }}</span>
                    <i class="bi bi-chevron-right"></i>
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-9">
        <div class="card-soft p-5 text-center text-muted">
            Sélectionnez une boutique dans la liste de gauche.
        </div>
    </div>
</div>
@endsection
