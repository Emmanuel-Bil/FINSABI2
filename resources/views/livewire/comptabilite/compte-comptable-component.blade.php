<div class="p-3">
    <h4 class="mb-3 font-weight-bold">📘 Gestion des Comptes Comptables</h4>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-4">
        <div class="form-row">
            <div class="col-md-3">
                <select wire:model="sous_categorie_id" class="form-control @error('sous_categorie_id') is-invalid @enderror">
                    <option value="">-- Sous-Catégorie --</option>
                    @foreach($sousCategories as $sc)
                        <option value="{{ $sc->id }}">{{ $sc->code }} - {{ $sc->intitule }}</option>
                    @endforeach
                </select>
                @error('sous_categorie_id') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-2">
                <input type="text" wire:model="numero" placeholder="Numéro" class="form-control @error('numero') is-invalid @enderror">
                @error('numero') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-4">
                <input type="text" wire:model="libelle" placeholder="Libellé" class="form-control @error('libelle') is-invalid @enderror">
                @error('libelle') <span class="text-danger">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-3">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas {{ $isEditing ? 'fa-edit' : 'fa-plus' }}"></i> {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
                @if ($isEditing)
                    <button type="button" class="btn btn-secondary ml-2" wire:click="resetForm">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                @endif
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead class="thead-light">
            <tr>
                <th>Numéro</th>
                <th>Libellé</th>
                <th>Sous-catégorie</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comptes as $compte)
                <tr>
                    <td>{{ $compte->numero }}</td>
                    <td>{{ $compte->libelle }}</td>
                    <td>{{ $compte->sousCategorie->intitule ?? '-' }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="edit({{ $compte->id }})">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger" wire:click="delete({{ $compte->id }})" onclick="confirm('Supprimer ce compte ?') || event.stopImmediatePropagation()">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center">Aucun compte trouvé.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
