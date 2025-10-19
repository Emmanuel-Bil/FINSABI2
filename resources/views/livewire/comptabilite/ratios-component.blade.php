<div>
    <h4 class="mb-4">📊 Gestion des Ratios Financiers</h4>

    @if(session()->has('success'))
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
            <div class="col-md-4">
                <input type="text" wire:model="nom" class="form-control @error('nom') is-invalid @enderror" placeholder="Nom du ratio">
                @error('nom') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-6">
                <input type="text" wire:model="formule" class="form-control @error('formule') is-invalid @enderror" placeholder="Formule du ratio (ex : actif_circulant / passif_courant)">
                @error('formule') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-{{ $isEditing ? 'warning' : 'primary' }} w-100">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i>
                    {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
                @if($isEditing)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary mt-2 w-100">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    <hr>

    {{-- Liste des ratios --}}
    <table class="table table-bordered table-sm">
        <thead class="thead-light">
            <tr>
                <th>Nom</th>
                <th>Formule</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ratios as $ratio)
                <tr>
                    <td>{{ $ratio->nom }}</td>
                    <td>{{ $ratio->formule }}</td>
                    <td>
                        <button wire:click="edit({{ $ratio->id }})" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $ratio->id }})" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce ratio ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Aucun ratio enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
