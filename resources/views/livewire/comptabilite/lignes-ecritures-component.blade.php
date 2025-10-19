<div>
    <h4 class="mb-4">🧾 Gestion des Lignes d'Écritures</h4>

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
                <select wire:model="ecriture_id" class="form-control @error('ecriture_id') is-invalid @enderror">
                    <option value="">-- Écriture --</option>
                    @foreach($ecritures ?? [] as $e)
                        <option value="{{ $e->id }}">
                            {{ optional($e)->reference ?? 'N/A' }} - {{ \Illuminate\Support\Str::limit(optional($e)->libelle ?? '', 40) }}
                        </option>
                    @endforeach
                </select>
                @error('ecriture_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-3">
                <select wire:model="compte_comptable_id" class="form-control @error('compte_comptable_id') is-invalid @enderror">
                    <option value="">-- Compte comptable --</option>
                    @foreach($comptes ?? [] as $c)
                        <option value="{{ $c->id }}">
                            {{ optional($c)->numero ?? 'N/A' }} - {{ optional($c)->libelle ?? '' }}
                        </option>
                    @endforeach
                </select>
                @error('compte_comptable_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-2">
                <input type="number" step="0.01" wire:model="debit" class="form-control @error('debit') is-invalid @enderror" placeholder="Débit">
                @error('debit') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-2">
                <input type="number" step="0.01" wire:model="credit" class="form-control @error('credit') is-invalid @enderror" placeholder="Crédit">
                @error('credit') <span class="invalid-feedback">{{ $message }}</span> @enderror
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

    {{-- Liste --}}
    <table class="table table-bordered table-sm">
        <thead class="thead-light">
            <tr>
                <th>Écriture</th>
                <th>Compte</th>
                <th>Débit</th>
                <th>Crédit</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lignes ?? [] as $ligne)
                <tr>
                    <td>{{ optional($ligne->ecriture)->reference ?? 'N/A' }}</td>
                    <td>{{ optional($ligne->compte)->numero ?? 'N/A' }} - {{ optional($ligne->compte)->libelle ?? '' }}</td>
                    <td>{{ number_format($ligne->debit ?? 0, 2, ',', ' ') }}</td>
                    <td>{{ number_format($ligne->credit ?? 0, 2, ',', ' ') }}</td>
                    <td>
                        <button wire:click="edit({{ $ligne->id }})" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $ligne->id }})" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cette ligne ?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune ligne enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
