@extends('adminlte::page')

@section('title', 'Modifier Agence')

@section('content_header')
    <h1>✏️ Modifier Agence</h1>
@stop

@section('content')
<form method="POST" action="{{ route('agences.update', $agence) }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label for="nom">Nom de l'agence</label>
        <input type="text" name="nom" class="form-control" value="{{ $agence->nom }}" required>
    </div>

    <div class="form-group">
        <label for="adresse">Adresse</label>
        <input type="text" name="adresse" class="form-control" value="{{ $agence->adresse }}" required>
    </div>

    <div class="form-group">
        <label for="compte_comptable_id">Compte Comptable</label>
        <select name="compte_comptable_id" class="form-control">
            <option value="">-- Aucun --</option>
            @foreach($comptes as $compte)
                <option value="{{ $compte->id }}" {{ $agence->compte_comptable_id == $compte->id ? 'selected' : '' }}>
                    {{ $compte->code }} - {{ $compte->intitule }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
    <a href="{{ route('agences.index') }}" class="btn btn-secondary">↩️ Retour</a>
</form>
@stop
