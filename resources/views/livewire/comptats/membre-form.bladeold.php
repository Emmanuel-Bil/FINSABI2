<div>
    <h3>Ajout d’un membre</h3>

    @if (session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="store" class="row g-3">
        <div class="col-md-6">
            <label>Nom</label>
            <input wire:model="nom" type="text" class="form-control">
            @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6">
            <label>Prénom</label>
            <input wire:model="prenom" type="text" class="form-control">
            @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6">
            <label>Date de naissance</label>
            <input wire:model="date_naissance" type="date" class="form-control">
            @error('date_naissance') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6">
            <label>Lieu de naissance</label>
            <input wire:model="lieu_naissance" type="date" class="form-control">
            @error('lieu_naissance') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6">
            <label>Contact 1</label>
            <input wire:model="contact1" type="text" class="form-control">
            @error('contact1') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        <div class="col-md-6">
            <label>Contact 2</label>
            <input wire:model="contact2" type="text" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Email</label>
            <input wire:model="email" type="email" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Type de pièce</label>
            <input wire:model="type_piece" type="text" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Numéro pièce</label>
            <input wire:model="numero_piece" type="text" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Date production pièce</label>
            <input wire:model="date_prod_piece" type="text" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Date expiration pièce</label>
            <input wire:model="date_expi_piece" type="text" class="form-control">
        </div>

        <div class="col-md-6">
            <label>Parents</label>
            <textarea wire:model="parents" class="form-control"></textarea>
        </div>

        <div class="col-md-6">
            <label>Ayants droit</label>
            <textarea wire:model="ayants_droit" class="form-control"></textarea>
        </div>

        <div class="col-md-6">
            <label>Quartier</label>
            <select wire:model="quartier_id" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach ($quartiers as $q)
                    <option value="{{ $q->id }}">{{ $q->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label>Compte Comptable</label>
            <select wire:model="compte_comptable_id" class="form-control">
                <option value="">-- Sélectionner --</option>
                @foreach ($comptes as $c)
                    <option value="{{ $c->id }}">{{ $c->code }} - {{ $c->libelle }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <button class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
