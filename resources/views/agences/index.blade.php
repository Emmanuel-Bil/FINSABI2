@extends('adminlte::page')

@section('title', 'Liste des Agences')

@section('content_header')
    <h1 class="text-center text-primary font-weight-bold">
        🏢 Liste des Agences
    </h1>
@stop

@section('content')
    <div class="mb-3 text-right">
        <a href="{{ route('agences.create') }}" class="btn btn-success">
            ➕ Ajouter une Agence
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow rounded">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="thead-dark">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Compte Comptable</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agences as $agence)
                            <tr class="text-center align-middle">
                                <td>{{ $agence->id }}</td>
                                <td>{{ $agence->nom }}</td>
                                <td>{{ $agence->adresse }}</td>
                                <td>
                                    {{ $agence->compteComptable ? $agence->compteComptable->numero . ' - ' . $agence->compteComptable->libelle : '—' }}
                                </td>
                                <td>
                                    <a href="{{ route('agences.edit', $agence) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                        ✏️
                                    </a>
                                    <form action="{{ route('agences.destroy', $agence) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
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
                                <td colspan="5" class="text-center text-muted">
                                    Aucune agence trouvée.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop
