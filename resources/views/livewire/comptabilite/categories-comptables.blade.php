<div>
    <h4>📘 Gestion des Catégories Comptables</h4>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Formulaire d'ajout / modification --}}
    <form wire:submit.prevent="{{ $isEditing ? 'update' : 'store' }}" class="mb-3">
        <div class="row">
            <div class="col-md-3 mb-2">
                <input wire:model="code" type="text" class="form-control @error('code') is-invalid @enderror" placeholder="Code" required>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-2">
                <input wire:model="intitule" type="text" class="form-control @error('intitule') is-invalid @enderror" placeholder="Intitulé" required>
                @error('intitule') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-4 mb-2">
                <select wire:model="classe_id" class="form-control @error('classe_id') is-invalid @enderror" required>
                    <option value="">-- Sélectionner la classe comptable --</option>
                    @foreach($classes as $classe)
                        <option value="{{ $classe->id }}">
                            {{ $classe->code }} - {{ $classe->intitule }}
                        </option>
                    @endforeach
                </select>
                @error('classe_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-1 mb-2">
                <button class="btn btn-{{ $isEditing ? 'warning' : 'primary' }}">
                    <i class="fas {{ $isEditing ? 'fa-edit' : 'fa-plus' }}"></i> {{ $isEditing ? 'Modifier' : 'Ajouter' }}
                </button>
            </div>
        </div>
        @if($isEditing)
            <button wire:click="resetForm" type="button" class="btn btn-secondary btn-sm mt-2">Annuler</button>
        @endif
    </form>

    {{-- Tableau des catégories --}}
    <table class="table table-bordered table-hover table-sm">
        <thead class="thead-light">
            <tr>
                <th>Code</th>
                <th>Intitulé</th>
                <th>Classe</th>
                <th style="width: 120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $cat)
                <tr>
                    <td>{{ $cat->code }}</td>
                    <td>{{ $cat->intitule }}</td>
                    <td>
                        {{ optional($cat->classe)->code }} {{ optional($cat->classe)->intitule ? '- ' . $cat->classe->intitule : '' }}
                    </td>
                    <td>
                        <button wire:click="edit({{ $cat->id }})" class="btn btn-sm btn-warning" title="Modifier">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button wire:click="delete({{ $cat->id }})" class="btn btn-sm btn-danger" title="Supprimer"
                            onclick="confirm('Confirmer la suppression ?') || event.stopImmediatePropagation()">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune catégorie enregistrée</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
