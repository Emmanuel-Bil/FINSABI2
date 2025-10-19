@extends('adminlte::page')

@section('title', 'Modifier un Quartier')

@section('content_header')
    <h1>✏️ Modifier Quartier</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('quartiers.update', $quartier) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nom">Nom du Quartier</label>
            <input type="text" name="nom" class="form-control" value="{{ $quartier->nom }}" required>
        </div>

        <div class="form-group">
            <label for="ville_id">Ville</label>
            <select name="ville_id" class="form-control" required>
                @foreach($villes as $ville)
                    <option value="{{ $ville->id }}" {{ $ville->id == $quartier->ville_id ? 'selected' : '' }}>
                        {{ $ville->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
        <a href="{{ route('quartiers.index') }}" class="btn btn-secondary">↩️ Retour</a>
    </form>
@stop
