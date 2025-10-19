@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Modifier Année</h2>
    <form method="POST" action="{{ route('annees.update', $annee) }}">
        @csrf @method('PUT')
        <div class="form-group">
            <label>Année</label>
            <input type="text" name="annee" class="form-control" value="{{ $annee->annee }}" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2">Mettre à jour</button>
    </form>
</div>
@endsection
