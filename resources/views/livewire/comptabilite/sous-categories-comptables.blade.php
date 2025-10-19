@php use Illuminate\Support\Str; @endphp

<div>
    <h4 class="mb-4"><i class="fas fa-sitemap text-primary"></i> Gestion des Sous-catégories & Comptes Comptables</h4>

    {{-- Message flash --}}
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
        <script>
            setTimeout(() => {
                $('.alert-dismissible').fadeOut('slow');
            }, 4000);
        </script>
    @endif

    {{-- Formulaire ajout/modif Sous-catégorie --}}
    <form wire:submit.prevent="{{ $isEditingSousCategorie ? 'update' : 'store' }}" class="mb-4">
        <div class="row g-2">
            <div class="col-md-3">
                <select wire:model="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror">
                    <option value="">-- Sélectionner catégorie --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->code }} - {{ $cat->intitule }}</option>
                    @endforeach
                </select>
                @error('categorie_id') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-2">
                <input type="text" wire:model="code" placeholder="Code" class="form-control @error('code') is-invalid @enderror">
                @error('code') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-4">
                <input type="text" wire:model="intitule" placeholder="Intitulé" class="form-control @error('intitule') is-invalid @enderror">
                @error('intitule') <span class="invalid-feedback">{{ $message }}</span> @enderror
            </div>
            <div class="col-md-3 d-flex">
                <button class="btn btn-{{ $isEditingSousCategorie ? 'warning' : 'primary' }} me-2">
                    <i class="fas fa-{{ $isEditingSousCategorie ? 'edit' : 'plus' }}"></i>
                    {{ $isEditingSousCategorie ? 'Modifier' : 'Ajouter' }}
                </button>
                @if($isEditingSousCategorie)
                    <button type="button" wire:click="resetForm" class="btn btn-secondary">Annuler</button>
                @endif
            </div>
        </div>
    </form>

    {{-- Barre de recherche --}}
    <div class="mb-3">
        <input type="text" class="form-control" wire:model.debounce.500ms="search" placeholder="🔍 Rechercher par code, intitulé ou catégorie...">
    </div>

    {{-- Accordéon des sous-catégories --}}
    <div class="accordion" id="sousCategoriesAccordion">
        @foreach($sous_categories->groupBy('categorie.intitule') as $categorieIntitule => $group)
            <div class="card mb-3 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <strong><i class="fas fa-layer-group me-2"></i>{{ $categorieIntitule }}</strong>
                </div>
                <div class="card-body p-3">
                    @foreach($group as $sc)
                        <div class="border-bottom py-2">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong>{{ $sc->code }}</strong> – {{ $sc->intitule }}
                                </div>
                                <div class="btn-group">
                                    <button wire:click="edit({{ $sc->id }})" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button wire:click="delete({{ $sc->id }})" class="btn btn-sm btn-danger" title="Supprimer"
                                        onclick="return confirm('Supprimer cette sous-catégorie ?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    <button wire:click="openAddCompteModal({{ $sc->id }})" class="btn btn-sm btn-success" title="Ajouter un compte">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            {{-- Table des comptes --}}
                            <table class="table table-sm table-hover mt-2">
                                <thead>
                                    <tr>
                                        <th>Numéro</th>
                                        <th>Libellé</th>
                                        <th width="100">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sc->comptesComptables as $compte)
                                        <tr>
                                            <td>{{ $compte->numero }}</td>
                                            <td>{{ $compte->libelle }}</td>
                                            <td>
                                                <button wire:click="editCompte({{ $compte->id }})" class="btn btn-sm btn-warning me-1">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button wire:click="deleteCompte({{ $compte->id }})" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Supprimer ce compte ?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    {{-- Modal Bootstrap --}}
    <div wire:ignore.self class="modal fade" id="compteModal" tabindex="-1" role="dialog" aria-labelledby="compteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form wire:submit.prevent="{{ $isEditingCompte ? 'updateCompte' : 'storeCompte' }}">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-file-invoice-dollar me-2"></i>{{ $isEditingCompte ? 'Modifier Compte' : 'Ajouter Compte' }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Numéro</label>
                            <input type="text" wire:model.defer="numero" class="form-control @error('numero') is-invalid @enderror">
                            @error('numero') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group mt-3">
                            <label>Libellé</label>
                            <input type="text" wire:model.defer="libelle" class="form-control @error('libelle') is-invalid @enderror">
                            @error('libelle') <span class="invalid-feedback">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="resetCompteForm" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">{{ $isEditingCompte ? 'Modifier' : 'Ajouter' }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- JS pour modale Bootstrap --}}
    <script>
        window.addEventListener('showCompteModal', () => {
            const modal = new bootstrap.Modal(document.getElementById('compteModal'));
            modal.show();
        });

        window.addEventListener('hideCompteModal', () => {
            const modalEl = document.getElementById('compteModal');
            const modal = bootstrap.Modal.getInstance(modalEl);
            modal.hide();
        });
    </script>
</div>
