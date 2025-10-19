<div class="container mt-4">
    

    <h3 class="text-center text-primary mb-4">🧾 Ouverture d’un Compte Client</h3>



    @if (session()->has('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        {{-- SECTION 1 : Informations du client --}}
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">👤 Informations sur le Membre</div>
            <div class="card-body">
                <div class="form-group">
                    <label>Membre</label>
                    <div class="d-flex gap-2">
                        <select class="form-control me-2" wire:model="membre_id">
                            <option value="">-- Choisir un membre --</option>
                            @foreach ($membres as $membre)
                                <option value="{{ $membre->id }}">{{ $membre->nom }} {{ $membre->prenom }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('membre.create') }}" class="btn btn-secondary">➕ Nouveau</a>
                    </div>
                    @error('membre_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- SECTION 2 : Détails du compte --}}
        <div class="card mb-4">
            <div class="card-header bg-info text-white">🏦 Paramètres du Compte</div>
            <div class="card-body">
                <div class="form-group mb-3">
                    <label>Type de Compte</label>
                    <select class="form-control" wire:model="type">
                        <option value="">-- Sélectionner --</option>
                        <option value="epargne">Épargne</option>
                        <option value="tontine">Tontine</option>
                        <option value="dat">Dépôt à Terme</option>
                        <option value="courant">Courant</option>
                    </select>
                    @error('type') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group mb-3">
                    <label>Compte Comptable Lié</label>
                    <select class="form-control" wire:model="compte_comptable_id">
                        <option value="">-- Choisir le compte comptable --</option>
                        @foreach($comptes_comptables as $c)
                            <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                        @endforeach
                    </select>
                    @error('compte_comptable_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Numéro de Compte (Auto)</label>
                    <input type="text" class="form-control" wire:model="numero_compte" readonly>
                    @error('numero_compte') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- SECTION 3 : Panier de frais --}}
        < <div class="card mb-4">
            <div class="card-header bg-warning">💸 Frais d’Ouverture à Facturer</div>
            <div class="card-body">
                <div class="form-group d-flex gap-2">
                    <select class="form-control me-2" wire:model="frais_id">
                        <option value="">-- Choisir un frais --</option>
                        @foreach ($frais_disponibles as $frais)
                            <option value="{{ $frais->id }}">{{ $frais->libelle }} — {{ number_format($frais->montant, 0, ',', ' ') }} FCFA</option>
                        @endforeach
                    </select>
                    <button type="button" wire:click="ajouterFrais" class="btn btn-primary">➕ Ajouter</button>
                </div>
                @error('frais_id') <span class="text-danger">{{ $message }}</span> @enderror
                @error('panier') <div class="text-danger">{{ $message }}</div> @enderror

                {{-- Tableau du panier --}}
                <div class="mt-4">
                    <h5>🧺 Détails du Panier</h5>
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Libellé</th>
                                <th class="text-end">Montant (FCFA)</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($panier as $index => $item)
                                <tr>
                                    <td>{{ $item['libelle'] }}</td>
                                    <td class="text-end">{{ number_format($item['montant'], 0, ',', ' ') }}</td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-danger" wire:click="supprimerFrais({{ $index }})">❌</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Aucun frais ajouté pour l’instant.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="table-info">
                                <th>Total</th>
                                <th class="text-end">{{ number_format($total, 0, ',', ' ') }} FCFA</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>>

        {{-- BOUTON VALIDATION --}}
        <div class="text-center mb-5">
            <button type="submit" class="btn btn-success btn-lg">
                💾 Créer le Compte & Générer la Facture
            </button>
        </div>
        
    </form>
</div>
