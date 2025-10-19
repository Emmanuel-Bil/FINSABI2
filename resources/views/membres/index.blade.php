@extends('adminlte::page')

@section('title', 'Liste des Membres')

@section('content_header')
    <h1 class="text-primary text-center font-weight-bold">
        👥 Liste des Membres
    </h1>
@stop

@section('content')

    {{-- Bouton d'ajout + message de succès --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('membres.create') }}" class="btn btn-primary">
            ➕ Ajouter un membre
        </a>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-0" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
    </div>

    {{-- Tableau des membres --}}
    <div class="card shadow-lg">
        <div class="card-header bg-dark text-white">
            <h3 class="card-title mb-0">📋 Liste des membres enregistrés</h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="bg-secondary text-white">
                        <tr class="text-center">
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Contact</th>
                            <th>Quartier</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($membres as $membre)
                            <tr>
                                <td>{{ $membre->nom }}</td>
                                <td>{{ $membre->prenom }}</td>
                                <td>{{ $membre->contact1 }}</td>
                                <td>{{ $membre->quartier->nom ?? 'N/A' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('membres.show', $membre) }}" 
                                       class="btn btn-info btn-sm" title="Voir le membre">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('membres.edit', $membre) }}" 
                                       class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('membres.destroy', $membre) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer ce membre ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                    <a href="{{ route('ouverture.compte.create', $membre->id) }}" 
                                       class="btn btn-success btn-sm" title="Ouvrir un compte">
                                        <i class="fas fa-wallet"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted p-3">
                                    Aucun membre trouvé.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($membres->hasPages())
            <div class="card-footer bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Affichage de 
                        <strong>{{ $membres->firstItem() }}</strong> 
                        à 
                        <strong>{{ $membres->lastItem() }}</strong> 
                        sur 
                        <strong>{{ $membres->total() }}</strong> membres
                    </div>
                    <div>
                        {{ $membres->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        @endif
    </div>

@stop
