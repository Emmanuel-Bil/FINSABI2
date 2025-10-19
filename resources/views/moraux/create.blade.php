@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Créer une personne morale</h2>

    <form action="{{ route('moraux.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('moraux.form')
        <button type="submit" class="btn btn-success">Enregistrer</button>
    </form>
</div>
@endsection
