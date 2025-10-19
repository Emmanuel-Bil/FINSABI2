<div>
    <h4 class="mb-3">📘 Gestion des Journaux Comptables</h4>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Formulaire d’ajout ou modification --}}
    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-4">
        <div class="row">
            <div class="col-md-4">
                <input type="text" wire:model.defer="code" placeholder="Code du journal"
                    class="form-control @error('code') is-invalid @enderror">
                @error('code') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-5">
                <input type="text" wire:model.defer="intitule" placeholder="Intitulé"
                    class="form-control @error('intitule') is-invalid @enderror">
                @error('intitule') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-{{ $isEditing ? 'warning' : 'primary' }} w-100">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i>
                    {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>

                @if ($isEditing)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary ml-2">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    <hr>

    {{-- Tableau des journaux --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>Code</th>
                    <th>Intitulé</th>
                    <th class="text-center" style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($journaux as $journal)
                    <tr>
                        <td>{{ $journal->code }}</td>
                        <td>{{ $journal->intitule }}</td>
                        <td class="text-center">
                            <button wire:click="edit({{ $journal->id }})" class="btn btn-sm btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button wire:click="delete({{ $journal->id }})" class="btn btn-sm btn-danger" title="Supprimer"
                                onclick="return confirm('Supprimer ce journal ?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">Aucun journal trouvé.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
