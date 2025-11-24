@extends('layouts.app_modern')
@section('title','Changer le rôle')
@section('breadcrumb','Changer le rôle')

@section('content')
    <div class="card-soft p-4">
        <h5 class="mb-3">Changer le rôle</h5>
        <form action="#" method="post">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Rôle</label>
                    <select name="role" class="form-select" required>
                        <option value="employe"  @selected(old('role',$user->role ?? '')=='employe')>Employé</option>
                        <option value="comptable" @selected(old('role',$user->role ?? '')=='comptable')>Comptable</option>
                        <option value="comptable_secondaire" @selected(old('role',$user->role ?? '')=='comptable_secondaire')>
                            Comptable secondaire
                        </option>
                        <option value="admin"    @selected(old('role',$user->role ?? '')=='admin')>Admin</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <button class="btn btn-primary" type="submit">Mettre à jour</button>
            </div>
        </form>
    </div>
@endsection
