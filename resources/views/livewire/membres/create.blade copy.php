<div class="container mt-4">
    <h3 class="text-primary text-center">➕ Ajouter un Membre</h3>

    <form wire:submit.prevent="save">
        <div class="row">
            {{-- Colonne gauche --}}
            <div class="col-md-6">
                <x-adminlte-input label="Nom" wire:model.defer="nom" name="nom" />
                <x-adminlte-input label="Prénom" wire:model.defer="prenom" name="prenom" />
                <x-adminlte-input type="date" label="Date de naissance" wire:model.defer="date_naissance" name="date_naissance" />
                <x-adminlte-input label="Lieu de naissance" wire:model.defer="lieu_naissance" name="lieu_naissance" />
                <x-adminlte-input label="Contact 1" wire:model.defer="contact1" name="contact1" />
                <x-adminlte-input label="Contact 2" wire:model.defer="contact2" name="contact2" />
                <x-adminlte-input label="Email" type="email" wire:model.defer="email" name="email" />
                <x-adminlte-input label="Photo" type="file" wire:model="photo" name="photo" />
                @if ($photo)
                    <img src="{{ $photo->temporaryUrl() }}" width="100" class="mt-2 rounded">
                @endif
            </div>

            {{-- Colonne droite --}}
            <div class="col-md-6">
                <x-adminlte-select name="type_piece" wire:model.defer="type_piece" label="Type de pièce" >
                    <option value="">-- Choisir --</option>
                    <option value="CNI">Carte nationale d'identité</option>
                    <option value="PASSPORT">Passeport</option>
                    <option value="ELECTEUR">Carte d'électeur</option>
                    <option value="EID">e-ID Togo</option>
                </x-adminlte-select>

                <x-adminlte-input label="Numéro de pièce" wire:model.defer="numero_piece" name="numero_piece" />
                <x-adminlte-input label="Date de production" type="date" wire:model.defer="date_prod_piece" name="date_prod_piece" />
                <x-adminlte-input label="Date d’expiration" type="date" wire:model.defer="date_expi_piece" name="date_expi_piece" />
                <x-adminlte-textarea name="parents" wire:model.defer="parents" label="Parents" />
                <x-adminlte-textarea name="ayants_droit" wire:model.defer="ayants_droit" label="Ayants-droit" />
                <x-adminlte-select name="quartier_id" wire:model.defer="quartier_id" label="Quartier">
                    <option value="">-- Choisir --</option>
                    @foreach($quartiers as $q)
                        <option value="{{ $q->id }}">{{ $q->nom }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-select name="compte_comptable_id" wire:model.defer="compte_comptable_id" label="Compte Comptable">
                    <option value="">-- Choisir --</option>
                    @foreach($comptes as $c)
                        <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
        </div>

        <div class="text-center mt-3">
            <x-adminlte-button type="submit" label="✅ Enregistrer" theme="success" />
            <a href="{{ route('membre.index') }}" class="btn btn-secondary">↩️ Retour</a>
        </div>
    </form>
</div>
