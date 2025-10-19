<div class="container mt-4">
    <h3 class="text-warning text-center">✏️ Modifier le Membre</h3>

    <form wire:submit.prevent="update">
        <div class="row">
            {{-- Colonne gauche --}}
            <div class="col-md-6">
                <x-adminlte-input label="Nom" wire:model.defer="membre.nom" name="nom" />
                <x-adminlte-input label="Prénom" wire:model.defer="membre.prenom" name="prenom" />
                <x-adminlte-input type="date" label="Date de naissance" wire:model.defer="membre.date_naissance" />
                <x-adminlte-input label="Lieu de naissance" wire:model.defer="membre.lieu_naissance" />
                <x-adminlte-input label="Contact 1" wire:model.defer="membre.contact1" />
                <x-adminlte-input label="Contact 2" wire:model.defer="membre.contact2" />
                <x-adminlte-input label="Email" type="email" wire:model.defer="membre.email" />
                <x-adminlte-input label="Photo (changer)" type="file" wire:model="photo_tmp" />
                @if ($membre->photo)
                    <img src="{{ asset('storage/'.$membre->photo) }}" width="80" class="mt-2 rounded">
                @endif
                @if ($photo_tmp)
                    <img src="{{ $photo_tmp->temporaryUrl() }}" width="80" class="mt-2 rounded">
                @endif
            </div>

            {{-- Colonne droite --}}
            <div class="col-md-6">
                <x-adminlte-input label="Type de pièce" wire:model.defer="membre.type_piece" />
                <x-adminlte-input label="Numéro de pièce" wire:model.defer="membre.numero_piece" />
                <x-adminlte-input label="Date de production" type="date" wire:model.defer="membre.date_prod_piece" />
                <x-adminlte-input label="Date d’expiration" type="date" wire:model.defer="membre.date_expi_piece" />
                <x-adminlte-textarea label="Parents" wire:model.defer="membre.parents" />
                <x-adminlte-textarea label="Ayants-droit" wire:model.defer="membre.ayants_droit" />
                <x-adminlte-select label="Quartier" wire:model.defer="membre.quartier_id">
                    <option value="">-- Choisir --</option>
                    @foreach($quartiers as $q)
                        <option value="{{ $q->id }}">{{ $q->nom }}</option>
                    @endforeach
                </x-adminlte-select>
                <x-adminlte-select label="Compte comptable" wire:model.defer="membre.compte_comptable_id">
                    <option value="">-- Choisir --</option>
                    @foreach($comptes as $c)
                        <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
        </div>

        <div class="text-center mt-3">
            <x-adminlte-button type="submit" label="✅ Enregistrer les modifications" theme="warning" />
            <a href="{{ route('membre.index') }}" class="btn btn-secondary">↩️ Retour</a>
        </div>
    </form>
</div>
