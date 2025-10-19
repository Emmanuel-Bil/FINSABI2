@extends('adminlte::page')

@section('title', 'Ajouter un Quartier')

@section('content_header')
    <h1>➕ Nouveau Quartier</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('quartiers.store') }}">
        @csrf

        <div class="form-group">
            <label for="nom">Nom du Quartier</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="ville_id">Ville</label>
            <select name="ville_id" class="form-control" required>
                <option value="">-- Sélectionnez une ville --</option>
                @foreach($villes as $ville)
                    <option value="{{ $ville->id }}">{{ $ville->nom }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">✅ Enregistrer</button>
        <a href="{{ route('quartiers.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
@stop
