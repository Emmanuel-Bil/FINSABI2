@extends('adminlte::page')

@section('title', 'Liste des Zones')

@section('content_header')
    <h1>🗺️ Liste des Zones</h1>
@stop

@section('content')
    <a href="{{ route('zones.create') }}" class="btn btn-primary mb-3">➕ Ajouter une Zone</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Nom</th>
                    <th>Quartier</th>
                    <th>Ville</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($zones as $zone)
                    <tr>
                        <td>{{ $zone->id }}</td>
                        <td>{{ $zone->code_zone }}</td>
                        <td>{{ $zone->nom }}</td>
                        <td>{{ $zone->quartier->nom }}</td>
                        <td>{{ $zone->quartier->ville->nom ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('zones.edit', $zone) }}" class="btn btn-sm btn-warning">✏️ Modifier</a>
                            <form action="{{ route('zones.destroy', $zone) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">🗑️ Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@stop
