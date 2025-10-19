<div class="container mt-4">
    <h4 class="mb-3">Gestion des Classes Comptables</h4>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}">
        <div class="row mb-2">
            <div class="col-md-3">
                <input type="text" wire:model="code" class="form-control" placeholder="Code">
                @error('code') <small class="text-danger">{{ $message }}</small> @enderror
                
            </div>
            <div class="col-md-6">
                <input type="text" wire:model="intitule" class="form-control" placeholder="Intitulé">
                @error('intitule') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas {{ $isEditing ? 'fa-edit' : 'fa-plus' }}"></i>
                    {{ $isEditing ? 'Modifier' : 'Ajouter' }}<br>
                </button>
                @if($isEditing)
                    <button type="button" class="btn btn-secondary" wire:click="resetForm">
                        <i class="fas fa-times"></i> Annuler
                    </button>
                @endif
            </div>
        </div>
    </form>

    <table class="table table-striped mt-3">
        <thead>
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
                        <button wire:click="edit({{ $classe->id }})" class="btn btn-sm btn-warning" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="Livewire.emit('triggerDeleteClasse', {{ $classe->id }})" 
                                class="btn btn-sm btn-danger ms-2" title="Supprimer">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center">Aucune classe trouvée.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Livewire.on('triggerDeleteClasse', id => {
            Swal.fire({
                title: 'Êtes-vous sûr ?',
                text: "Cette action est irréversible.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e3342f',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    Livewire.emit('confirmDeleteClasse', id);
                }
            });
        });
    </script>
@endpush
