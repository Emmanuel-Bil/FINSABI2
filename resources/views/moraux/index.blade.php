@extends('adminlte::page')

@section('content')
<div class="container">
    <h2 class="text-primary text-center">🏢 Liste des personnes morales</h2>

    <a href="{{ route('moraux.create') }}" class="btn btn-primary mb-3">+ Nouvelle personne morale</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>Raison sociale</th>
                            <th>Forme juridique</th>
                            <th>RCCM</th>
                            <th>NIF</th>
                            <th>Personnes liées</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($moraux as $moral)
                            <tr>
                                <td>{{ $moral->raison_sociale }}</td>
                                <td>{{ $moral->forme_juridique }}</td>
                                <td>{{ $moral->rccm }}</td>
                                <td>{{ $moral->nif }}</td>
                                <td>{{ $moral->personnes_count }}</td>
                                <td class="text-center">
                                    <a href="{{ route('moraux.show', $moral) }}" class="btn btn-info btn-sm" title="Voir">👁️</a>
                                    <a href="{{ route('moraux.edit', $moral) }}" class="btn btn-warning btn-sm" title="Modifier">✏️</a>
                                    <form action="{{ route('moraux.destroy', $moral) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm" title="Supprimer">🗑️</button>
                                    </form>
                                    {{-- Bouton ouverture de compte --}}
                                    <a href="{{ route('comptes.createMoral', $moral->id) }}" 
                                    class="btn btn-success btn-sm" 
                                    title="Ouvrir un compte">
                                    💳
                                    </a>
                                    
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Aucune personne morale trouvée.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-3">
        {{ $moraux->links() }}
    </div>
</div>
@endsection
