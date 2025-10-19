@extends('adminlte::page')

@section('title', 'Liste des Villes')

@section('content_header')
    <h1 class="text-center text-primary font-weight-bold">
        🏙️ Liste des Villes
    </h1>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="mb-3 text-right">
        <a href="{{ route('villes.create') }}" class="btn btn-success">
            ➕ Ajouter une ville
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>🏙️ Ville</th>
                    <th>🌍 Pays</th>
                    <th class="text-center">⚙️ Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($villes as $ville)
                    <tr>
                        <td>{{ $ville->nom }}</td>
                        <td>{{ $ville->pays->nom }}</td>
                        <td class="text-center">
                            <a href="{{ route('villes.show', $ville) }}" class="btn btn-sm btn-outline-info" title="Voir">
                                👁️
                            </a>
                            <a href="{{ route('villes.edit', $ville) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                ✏️
                            </a>
                            <form action="{{ route('villes.destroy', $ville) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette ville ?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Supprimer">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucune ville enregistrée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@stop
