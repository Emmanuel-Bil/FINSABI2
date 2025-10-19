<div class="container mt-4">
    <h3 class="mb-3">Gestion des classes comptables</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}">
        <div class="form-group">
            <label for="code">Code</label>
            <input type="text" id="code" class="form-control mb-2" wire:model="code" placeholder="Code" required>
            @error('code') <small class="text-danger">{{ $message }}</small> @enderror

            <label for="intitule">Intitulé</label>
            <input type="text" id="intitule" class="form-control mb-2" wire:model="intitule" placeholder="Intitulé" required>
            @error('intitule') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}"
                wire:loading.attr="disabled">
            {{ $isEditing ? 'Modifier' : 'Ajouter' }}
        </button>

        @if($isEditing)
            <button type="button" wire:click="resetForm" class="btn btn-secondary ml-2">Annuler</button>
        @endif
    </form>

    <hr>

    <table class="table table-bordered mt-3">
        <thead class="thead-light">
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($classes as $classe)
                <tr>
                    <td>{{ $classe->code }}</td>
                    <td>{{ $classe->intitule }}</td>
                    <td>
                        <button wire:click="edit({{ $classe->id }})"
                                class="btn btn-sm btn-warning"
                                wire:loading.attr="disabled">
                            Modifier
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center">Aucune classe enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
