@extends('adminlte::page')

@section('title', 'Paiement Facture')

@section('content')
<div class="container mt-5">
    <h3 class="text-center text-primary mb-4">🧾 Paiement de la Facture #{{ $facture->id }}</h3>

    {{-- 🔔 Messages flash --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- 👤 Infos Membre --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-info text-white">
            👤 Informations du Membre
        </div>
        <div class="card-body">
            @if ($facture->membre) {{-- Cas Physique --}}
                <p><strong>Nom :</strong> {{ $facture->membre->nom }} {{ $facture->membre->prenom }}</p>
                <p><strong>ID Membre :</strong> {{ $facture->membre->id }}</p>
            @elseif ($facture->membreMoral) {{-- Cas Moral --}}
                <p><strong>Raison sociale :</strong> {{ $facture->membreMoral->raison_sociale }}</p>
                <p><strong>ID Membre :</strong> {{ $facture->membreMoral->id }}</p>
                <p><strong>Email :</strong> {{ $facture->membreMoral->email ?? '—' }}</p>
            @endif

            <p><strong>Date de Facturation :</strong> {{ $facture->created_at->format('d/m/Y') }}</p>
            <p>
                <strong>Statut :</strong>
                @if ($facture->est_regle)
                    <span class="badge bg-success">✅ Réglée</span>
                @else
                    <span class="badge bg-warning text-dark">⏳ En attente</span>
                @endif
            </p>
        </div>
    </div>

    {{-- 💸 Détails --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-warning">
            💸 Détails de la Facture
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr class="text-center">
                            <th>Description</th>
                            <th>Montant (FCFA)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($facture->ligneFactures as $ligne)
                            <tr>
                                <td>{{ $ligne->description }}</td>
                                <td class="text-end">{{ number_format($ligne->montant, 0, ',', ' ') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <th>Total à Payer</th>
                            <th class="text-end">{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- 🧾 Paiement --}}
    <div class="text-center mb-5">
        @if (!$facture->est_regle)
            <form action="{{ route('factures.payer', $facture->id) }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-success btn-lg px-5">
                    💳 Payer Maintenant
                </button>
            </form>
        @else
            <div class="alert alert-success text-center">
                🎉 Cette facture a déjà été réglée.
            </div>
        @endif

        <a href="{{ route('factures.index') }}" class="btn btn-secondary mt-3">
            ⬅️ Retour à la liste des factures
        </a>
    </div>
</div>
@endsection
