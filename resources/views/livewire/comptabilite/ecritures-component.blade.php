<div>
    <h4 class="mb-4">🧾 Gestion des Écritures Comptables</h4>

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
            <div class="col-md-3">
                <input type="date" wire:model="date" class="form-control @error('date') is-invalid @enderror">
                @error('date') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-3">
                <select wire:model="journal_id" class="form-control @error('journal_id') is-invalid @enderror">
                    <option value="">-- Journal --</option>
                    @foreach($journaux as $j)
                        <option value="{{ $j->id }}">{{ $j->code }} - {{ $j->intitule }}</option>
                    @endforeach
                </select>
                @error('journal_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-3">
                <input type="text" wire:model="reference" placeholder="Référence" class="form-control @error('reference') is-invalid @enderror">
                @error('reference') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-3">
                <input type="text" wire:model="libelle" placeholder="Libellé" class="form-control @error('libelle') is-invalid @enderror">
                @error('libelle') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-3 d-flex">
            <button type="submit" class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                <i class="fas fa-{{ $isEditing ? 'edit' : 'plus' }}"></i> {{ $isEditing ? 'Modifier' : 'Ajouter' }}
            </button>
            @if($isEditing)
                <button type="button" wire:click="resetForm" class="btn btn-secondary ml-2">Annuler</button>
            @endif
        </div>
    </form>

    <hr>

    {{-- Liste --}}
    <table class="table table-bordered table-sm">
        <thead class="thead-light">
            <tr>
                <th>Date</th>
                <th>Journal</th>
                <th>Référence</th>
                <th>Libellé</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ecritures as $ecriture)
                <tr>
                    <td>{{ $ecriture->date }}</td>
                    <td>{{ $ecriture->journal->code }}</td>
                    <td>{{ $ecriture->reference }}</td>
                    <td>{{ Str::limit($ecriture->libelle, 60) }}</td>
                    <td>
                        <button wire:click="edit({{ $ecriture->id }})" class="btn btn-sm btn-warning" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $ecriture->id }})" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette écriture ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune écriture enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
