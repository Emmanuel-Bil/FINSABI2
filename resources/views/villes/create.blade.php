@extends('adminlte::page')

@section('title', 'Ajouter une ville')

@section('content_header')
    <h1 class="text-primary">➕ Ajouter une Ville</h1>
@stop

@section('content')
    <form action="{{ route('villes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Nom de la ville</label>
            <input type="text" name="nom" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Pays</label>
            <select name="pays_id" class="form-control" required>
                <option value="">-- Choisir un pays --</option>
                @foreach($pays as $p)
                    <option value="{{ $p->id }}">{{ $p->nom }}</option>
                @endforeach
            </select>
        </div>

        <x-adminlte-button type="submit" label="Enregistrer" theme="success" icon="fas fa-save" class="mt-3" />
    </form>
@endsection
