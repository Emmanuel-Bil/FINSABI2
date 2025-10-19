<div class="container mt-4">
    
    <h3 class="text-center text-primary">👤 Nouveau Membre</h3>

    @if (session()->has('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="store" enctype="multipart/form-data">
        <div class="row">
            {{-- Infos personnelles --}}
            <div class="col-md-3">
                @include('components.input', ['label' => 'Nom', 'model' => 'nom'])
                @include('components.input', ['label' => 'Prénom', 'model' => 'prenom'])
                @include('components.input', ['label' => 'Date Naissance', 'model' => 'date_naissance', 'type' => 'date'])
                @include('components.input', ['label' => 'Lieu Naissance', 'model' => 'lieu_naissance'])
                @include('components.select', ['label' => 'Sexe', 'model' => 'sexe', 'options' => ['masculin' => 'Masculin', 'feminin' => 'Féminin']])
                @include('components.input', ['label' => 'Profession', 'model' => 'profession'])
            </div>

            {{-- Contacts & Identité --}}
            <div class="col-md-3">
                @include('components.input', ['label' => 'Contact 1', 'model' => 'contact1'])
                @include('components.input', ['label' => 'Contact 2', 'model' => 'contact2'])
                @include('components.input', ['label' => 'Email', 'model' => 'email', 'type' => 'email'])
                @include('components.select', ['label' => 'Type de Pièce', 'model' => 'type_piece', 'options' => ['CNI' => 'CNI', 'Passeport' => 'Passeport']])
                @include('components.input', ['label' => 'N° Pièce', 'model' => 'numero_piece'])
                @include('components.input', ['label' => 'Date Délivrance', 'model' => 'date_prod_piece', 'type' => 'date'])
                @include('components.input', ['label' => 'Date Expiration', 'model' => 'date_expi_piece', 'type' => 'date'])
            </div>

            {{-- Adresse et état civil --}}
            <div class="col-md-3">
                @include('components.input', ['label' => 'Parents', 'model' => 'parents'])
                @include('components.input', ['label' => 'Ayants droit', 'model' => 'ayants_droit'])
                <div class="form-group">
                    <label>Quartier</label>
                    <select class="form-control" wire:model="quartier_id">
                        <option value="">-- Sélectionner --</option>
                        @foreach($quartiers as $q)
                            <option value="{{ $q->id }}">{{ $q->nom }}</option>
                        @endforeach
                    </select>
                    @error('quartier_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                @include('components.input', ['label' => 'Statut domicile', 'model' => 'domicile_statut'])
                @include('components.input', ['label' => 'Durée domicile (années)', 'model' => 'duree_domicile', 'type' => 'number'])
                @include('components.input', ['label' => 'Catégorie d’âge', 'model' => 'categorie_age'])
            </div>

            {{-- Autres infos --}}
            <div class="col-md-3">
                @include('components.select', ['label' => 'Civilité', 'model' => 'civilite', 'options' => ['Mr' => 'Mr', 'Mme' => 'Mme', 'Mlle' => 'Mlle']])
                @include('components.input', ['label' => 'Situation Matrimoniale', 'model' => 'situation_matrimoniale'])
                @include('components.input', ['label' => 'Nom de l\'époux(se)', 'model' => 'nom_epoux_se'])
                <div class="form-group">
                    <label>Compte Comptable</label>
                    <select class="form-control" wire:model="compte_comptable_id">
                        <option value="">-- Sélectionner --</option>
                        @foreach($comptes as $c)
                            <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                        @endforeach
                    </select>
                    @error('compte_comptable_id') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                {{-- Photo --}}
                <div class="form-group">
                    <label>Photo</label>
                    <input type="file" class="form-control" wire:model="photo">
                    @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
                    @if ($photo)
                        <img src="{{ $photo->temporaryUrl() }}" class="img-thumbnail mt-2" width="100">
                    @endif
                </div>
            </div>
        </div>

        {{-- Héritiers dynamiques --}}
        <div class="mt-4">
            <h5>🧬 Héritiers</h5>
            @foreach ($heritiers as $index => $heritier)
                <div class="row mb-2">
                    <div class="col-md-5">
                        <input type="text" class="form-control" placeholder="Nom héritier"
                               wire:model="heritiers.{{ $index }}.nom">
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control" placeholder="Lien parenté"
                               wire:model="heritiers.{{ $index }}.lien">
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger" wire:click="removeHeritier({{ $index }})">❌</button>
                    </div>
                </div>
            @endforeach
            <button type="button" class="btn btn-secondary" wire:click="addHeritier">➕ Ajouter un héritier</button>
        </div>

        {{-- Submit --}}
        <div class="text-center mt-4">
            <button class="btn btn-primary btn-lg">💾 Enregistrer</button>
        </div>
    </form>
</div>
