<div class="container mt-4">
    <h3 class="text-center text-primary">👤 Nouveau Membre</h3>

    @if (session()->has('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <form wire:submit.prevent="store" enctype="multipart/form-data">
        <div class="row">
            {{-- Nom et prénom --}}
            <div class="col-md-4">
                <label>Nom</label>
                <input type="text" wire:model="nom" class="form-control">
                @error('nom') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-4">
                <label>Prénom</label>
                <input type="text" wire:model="prenom" class="form-control">
                @error('prenom') <span class="text-danger">{{ $message }}</span> @enderror
            </div>

            <div class="col-md-4">
                <label>Date de naissance</label>
                <input type="date" wire:model="date_naissance" class="form-control">
                @error('date_naissance') <span class="text-danger">{{ $message }}</span> @enderror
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

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-primary btn-lg">💾 Enregistrer</button>
        </div>
    </form>
</div>
