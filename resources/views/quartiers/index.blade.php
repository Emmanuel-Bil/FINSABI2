@extends('adminlte::page')

@section('title', 'Liste des Quartiers')

@section('content_header')
    <h1 class="mb-3">🏘️ Liste des Quartiers</h1>
@stop

@section('content')
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="{{ route('quartiers.create') }}" class="btn btn-success">
            ➕ Ajouter un Quartier
        </a>

        <form method="GET" action="{{ route('quartiers.index') }}" class="form-inline">
            <input type="text" name="search" class="form-control mr-2" placeholder="🔍 Rechercher..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-outline-primary">Rechercher</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>🏷️ Nom</th>
                    <th>📍 Ville</th>
                    <th style="width: 180px;">⚙️ Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($quartiers as $quartier)
                    <tr>
                        <td>{{ $quartier->id }}</td>
                        <td>{{ $quartier->nom }}</td>
                        <td>{{ $quartier->ville->nom }}</td>
                        <td>
                            <a href="{{ route('quartiers.edit', $quartier) }}" class="btn btn-sm btn-warning">
                                ✏️
                            </a>
                            <form action="{{ route('quartiers.destroy', $quartier) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">🗑️</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun quartier trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination si utilisée --}}
    {{-- {{ $quartiers->links() }} --}}
@stop
