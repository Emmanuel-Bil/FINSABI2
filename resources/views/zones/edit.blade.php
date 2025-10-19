@extends('adminlte::page')

@section('title', 'Modifier Zone')

@section('content_header')
    <h1>✏️ Modifier Zone</h1>
@stop

@section('content')
<form method="POST" action="{{ route('zones.update', $zone) }}">
    @csrf
    @method('PUT')
    
    <div class="form-group">
        <label for="nom">Code de la Zone</label>
        <input type="text" name="nom" class="form-control" required>
    </div>

    <div class="form-group">
        <label for="nom">Nom de la Zone</label>
        <input type="text" name="nom" class="form-control" value="{{ $zone->nom }}" required>
    </div>

    <div class="form-group">
        <label for="quartier_id">Quartier</label>
        <select name="quartier_id" class="form-control" required>
            @foreach($quartiers as $quartier)
                <option value="{{ $quartier->id }}" {{ $zone->quartier_id == $quartier->id ? 'selected' : '' }}>
                    {{ $quartier->nom }} ({{ $quartier->ville->nom ?? 'N/A' }})
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">💾 Mettre à jour</button>
    <a href="{{ route('zones.index') }}" class="btn btn-secondary">↩️ Retour</a>
</form>
@stop
