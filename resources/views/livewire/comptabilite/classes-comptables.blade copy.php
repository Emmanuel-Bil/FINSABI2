<div class="mt-3">
    <h4>Gestion des Classes Comptables</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-3">
        <div class="row">
            <div class="col-md-4">
                <input type="text" class="form-control mb-2" placeholder="Code" wire:model="code">
                <input type="text" class="form-control mb-2" placeholder="Intitulé" wire:model="intitule">
            </div>
            <div class="col-md-4 d-flex align-items-start">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i> {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
                @if($isEditing)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary ml-2">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($classes as $classe)
                <tr>
                    <td>{{ $classe->code }}</td>
                    <td>{{ $classe->intitule }}</td>
                    <td>
                        <button wire:click="edit({{ $classe->id }})" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $classe->id }})" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
