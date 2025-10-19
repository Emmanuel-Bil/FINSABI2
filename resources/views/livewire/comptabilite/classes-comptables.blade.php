<div class="container mt-4">
    <h4 class="mb-3">📘 Gestion des Classes Comptables</h4>

    {{-- Message flash --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Formulaire création / édition --}}
    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}">
        <div class="form-row">
            <div class="col-md-4 mb-2">
                <input type="text" class="form-control @error('code') is-invalid @enderror" wire:model="code" placeholder="Code">
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-2">
                <input type="text" class="form-control @error('intitule') is-invalid @enderror" wire:model="intitule" placeholder="Intitulé">
                @error('intitule') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i> {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
                @if ($isEditing)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary ml-1">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    <hr>

    {{-- Tableau des classes --}}
    <table class="table table-bordered table-hover table-sm">
        <thead class="thead-light">
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $classe)
                <tr>
                    <td>{{ $classe->code }}</td>
                    <td>{{ $classe->intitule }}</td>
                    <td>
                        <button wire:click="edit({{ $classe->id }})" class="btn btn-sm btn-outline-warning" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $classe->id }})" class="btn btn-sm btn-outline-danger" title="Supprimer" onclick="return confirm('Confirmer la suppression ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Aucune classe enregistrée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
