@extends('adminlte::page')

@section('title', 'Nouvelle Zone')

@section('content_header')
    <h1>➕ Nouvelle Zone</h1>
@stop

@section('content')
<form method="POST" action="{{ route('zones.store') }}">
    @csrf

    <div class="form-group">
        <label for="nom">Code de la Zone</label>
        <input type="text" name="nom" class="form-control" required>
    </div>
    <div class="form-group">
        <label for="nom">Nom de la Zone</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="quartier_id">Quartier</label>
        <select name="quartier_id" class="form-control" required>
            <option value="">-- Sélectionnez un quartier --</option>
            @foreach($quartiers as $quartier)
                <option value="{{ $quartier->id }}">
                    {{ $quartier->nom }} ({{ $quartier->ville->nom ?? 'N/A' }})
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-success">✅ Enregistrer</button>
    <a href="{{ route('zones.index') }}" class="btn btn-secondary">↩️ Retour</a>
</form>
@stop
