<div class="container mt-4">
    <h3 class="text-center text-primary">🧾 Ouverture d’un Compte Client</h3>

    @if (session()->has('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        {{-- Membre --}}
        <div class="form-group">
            <label>Membre</label>
            <div class="d-flex">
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

        {{-- Type de compte --}}
        <div class="form-group">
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

        {{-- Compte comptable --}}
        <div class="form-group">
            <label>Compte Comptable Lié</label>
            <select class="form-control" wire:model="compte_comptable_id">
                <option value="">-- Choisir le compte comptable --</option>
                @foreach($comptes_comptables as $c)
                    <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                @endforeach
            </select>
            @error('compte_comptable_id') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- Numéro de compte --}}
        <div class="form-group">
            <label>Numéro de Compte Généré</label>
            <input type="text" class="form-control" wire:model="numero_compte" readonly>
            @error('numero_compte') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- Bouton --}}
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success btn-lg">💾 Créer le Compte et Générer la Facture</button>
        </div>
    </form>
</div>
<script>
    window.addEventListener('redirectTo', event => {
        window.location.href = event.detail.url;
    });
</script>
