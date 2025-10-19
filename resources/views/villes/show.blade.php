@extends('adminlte::page')

@section('title', 'Détails de la ville')

@section('content_header')
    <h1 class="text-info">👁️ Détails de la Ville</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <p><strong>Nom :</strong> {{ $ville->nom }}</p>
            <p><strong>Pays :</strong> {{ $ville->pays->nom }}</p>
        </div>
    </div>

    <a href="{{ route('villes.edit', $ville) }}" class="btn btn-warning">✏️ Modifier</a>
    <a href="{{ route('villes.index') }}" class="btn btn-secondary">↩️ Retour</a>
@stop
