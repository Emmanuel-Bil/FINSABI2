@extends('adminlte::page')

@section('title', 'Modifier la ville')

@section('content_header')
    <h1 class="text-warning">✏️ Modifier la Ville</h1>
@stop

@section('content')
    <form action="{{ route('villes.update', $ville) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nom de la ville</label>
            <input type="text" name="nom" value="{{ $ville->nom }}" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Pays</label>
            <select name="pays_id" class="form-control" required>
                <option value="">-- Choisir un pays --</option>
                @foreach($pays as $p)
                    <option value="{{ $p->id }}" {{ $ville->pays_id == $p->id ? 'selected' : '' }}>
                        {{ $p->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <x-adminlte-button label="Mettre à jour" theme="warning" icon="fas fa-save" class="mt-3" />
        <a href="{{ route('villes.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </form>
@stop
