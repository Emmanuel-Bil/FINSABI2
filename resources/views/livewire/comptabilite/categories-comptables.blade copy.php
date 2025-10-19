<div>
    <h4>📘Gestion Catégories Comptables</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-3">
        <div class="row">
            <div class="col-md-3">
                <input wire:model="code" type="text" class="form-control" placeholder="Code" required>
            </div>
            <div class="col-md-4">
                <input wire:model="intitule" type="text" class="form-control" placeholder="Intitulé" required>
            </div>
            <div class="col-md-4">
                <select wire:model="classe_id" class="form-control" required>
                    <option value="">-- Classe comptable --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}">{{ $classe->code }} - {{ $classe->intitule }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas {{ $isEditing ? 'fa-edit' : 'fa-plus' }}"></i>
                </button>
            </div>
        </div>
        @if($isEditing)
            <button wire:click="resetForm" type="button" class="btn btn-secondary btn-sm mt-2">Annuler</button>
        @endif
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
                <tr>
                    <td>{{ $cat->code }}</td>
                    <td>{{ $cat->intitule }}</td>
                    <td>{{ $cat->classe->code ?? '' }}</td>
                    <td>
                        <button wire:click="edit({{ $cat->id }})" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $cat->id }})" class="btn btn-sm btn-danger" onclick="confirm('Confirmer la suppression ?') || event.stopImmediatePropagation()">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
