<div class="container mt-4">
    <h3 class="mb-3">Gestion des catégories comptables</h3>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Formulaire --}}
    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}">
        <div class="form-row">
            <div class="col-md-3">
                <input type="text" class="form-control mb-2" wire:model.defer="code" placeholder="Code" required>
            </div>
            <div class="col-md-4">
                <input type="text" class="form-control mb-2" wire:model.defer="intitule" placeholder="Intitulé" required>
            </div>
            <div class="col-md-3">
                <select class="form-control mb-2" wire:model.defer="classe_id" required>
                    <option value="">-- Choisir une classe --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}">{{ $classe->code }} - {{ $classe->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }} btn-block">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i>
                    {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
            </div>
        </div>
        @if($isEditing)
            <button type="button" wire:click="resetForm" class="btn btn-secondary mt-2">
                <i class="fas fa-times-circle"></i> Annuler
            </button>
        @endif
    </form>

    <hr>

    {{-- Tableau --}}
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
                <tr>
                    <td>{{ $cat->code }}</td>
                    <td>{{ $cat->intitule }}</td>
                    <td>{{ $cat->classe->code }} - {{ $cat->classe->intitule }}</td>
                    <td>
                        <button wire:click="edit({{ $cat->id }})" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $cat->id }})" class="btn btn-sm btn-danger" onclick="return confirm('Confirmer la suppression ?')">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucune catégorie trouvée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
