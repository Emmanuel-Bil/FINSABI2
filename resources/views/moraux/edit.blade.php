@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Modifier la personne morale</h2>

   <form action="{{ route('moraux.update', $moral->id) }}" method="POST">
    @csrf
    @method('PUT')
        @include('moraux.formedit')
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
