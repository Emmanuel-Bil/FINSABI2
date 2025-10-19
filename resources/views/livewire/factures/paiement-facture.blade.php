<div class="container mt-4">
    <h3 class="text-center text-primary">💵 Paiement de la Facture #{{ $facture->id }}</h3>

    @if (session()->has('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    @error('general')
        <div class="alert alert-danger text-center">{{ $message }}</div>
    @enderror

    {{-- Infos facture --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            📋 Détails de la Facture
        </div>
        <div class="card-body">
            <p><strong>Membre :</strong> {{ $facture->membre->nom }} {{ $facture->membre->prenom }}</p>
            <p><strong>Montant total :</strong> {{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</p>
            <p><strong>Statut :</strong> 
                @if($facture->est_regle)
                    <span class="badge bg-success">Réglée</span>
                @else
                    <span class="badge bg-warning">Non réglée</span>
                @endif
            </p>
        </div>
    </div>

    {{-- Lignes de facture --}}
    <div class="card mb-4">
        <div class="card-header bg-secondary text-white">
            🧾 Frais Détailés
        </div>
        <div class="card-body p-0">
            <table class="table table-sm table-bordered m-0">
                <thead class="table-light">
                    <tr>
                        <th>Description</th>
                        <th>Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @if($facture && $facture->ligneFactures)
                        @foreach($facture->ligneFactures as $ligne)
                            <tr>
                                <td>{{ $ligne->description }}</td>
                                <td>{{ number_format($ligne->montant, 0, ',', ' ') }} FCFA</td>
                            </tr>
                        @endforeach
                    @else
                        <tr><td colspan="2" class="text-center text-muted">Aucune ligne de frais.</td></tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- Formulaire de paiement --}}
    <form wire:submit.prevent="regler">
        <div class="card">
            <div class="card-header bg-success text-white">
                💰 Formulaire de Paiement
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Date du paiement</label>
                    <input type="date" class="form-control" wire:model="date_paiement">
                    @error('date_paiement') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Montant</label>
                    <input type="number" class="form-control" wire:model="montant">
                    @error('montant') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Mode de paiement</label>
                    <select class="form-control" wire:model="mode">
                        <option value="">-- Sélectionner --</option>
                        <option value="espèces">Espèces</option>
                        <option value="mobile">Mobile Money</option>
                        <option value="virement">Virement Bancaire</option>
                    </select>
                    @error('mode') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="text-center mt-4">
                    <button class="btn btn-primary btn-lg" type="submit">
                        ✅ Régler la facture
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
