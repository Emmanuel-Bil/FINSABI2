<div>
    <h4 class="mb-4">📘 Gestion des Journaux Comptables</h4>

    {{-- Message de succès --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Formulaire --}}
    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-4">
        <div class="row">
            <div class="col-md-3">
                <input type="text" wire:model="code" class="form-control @error('code') is-invalid @enderror" placeholder="Code">
                @error('code') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-6">
                <input type="text" wire:model="intitule" class="form-control @error('intitule') is-invalid @enderror" placeholder="Intitulé du journal">
                @error('intitule') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-3 d-flex gap-1">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }} w-100">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i>
                    {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
                @if ($isEditing)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary ml-2">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    {{-- Tableau des journaux --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>#</th>
                    <th>Code</th>
                    <th>Intitulé</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journaux as $index => $journal)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $journal->code }}</td>
                        <td>{{ $journal->intitule }}</td>
                        <td>
                            <button wire:click="edit({{ $journal->id }})" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="delete({{ $journal->id }})" class="btn btn-sm btn-danger" title="Supprimer"
                                onclick="return confirm('Confirmer la suppression ?')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Aucun journal disponible.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
