@extends('adminlte::page')

@section('title', 'Liste des Factures')

@section('content')
<div class="container">
    <h3 class="text-center text-primary my-4">📄 Liste des Factures</h3>

    {{-- Filtres --}}
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <label for="membre_id">👤 Membre</label>
            <select name="membre_id" id="membre_id" class="form-control">
                <option value="">-- Tous --</option>
                @foreach ($membres as $membre)
                    <option value="{{ $membre->id }}" {{ request('membre_id') == $membre->id ? 'selected' : '' }}>
                        {{ $membre->nom }} {{ $membre->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label for="statut">📌 Statut</label>
            <select name="statut" id="statut" class="form-control">
                <option value="">-- Tous --</option>
                <option value="reglee" {{ request('statut') == 'reglee' ? 'selected' : '' }}>✅ Réglée</option>
                <option value="attente" {{ request('statut') == 'attente' ? 'selected' : '' }}>⌛ En attente</option>
            </select>
        </div>

        <div class="col-md-2">
            <label for="date_debut">📅 Début</label>
            <input type="date" name="date_debut" id="date_debut" class="form-control" value="{{ request('date_debut') }}">
        </div>

        <div class="col-md-2">
            <label for="date_fin">📅 Fin</label>
            <input type="date" name="date_fin" id="date_fin" class="form-control" value="{{ request('date_fin') }}">
        </div>

        <div class="col-md-3 d-flex align-items-end gap-2">
            <button class="btn btn-primary w-100"><i class="fas fa-search"></i> Rechercher</button>
            <a href="{{ route('factures.index') }}" class="btn btn-secondary w-100"><i class="fas fa-sync-alt"></i> Réinitialiser</a>
        </div>
    </form>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    {{-- Tableau --}}
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>Membre</th>
                    <th>Montant Total</th>
                    <th>Statut</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($factures as $facture)
                    <tr>
                        <td class="text-center">#{{ $facture->id }}</td>
                        <td>{{ $facture->membre->nom }} {{ $facture->membre->prenom }}</td>
                        <td class="text-end">{{ number_format($facture->montant_total, 0, ',', ' ') }} FCFA</td>
                        <td class="text-center">
                            @if ($facture->est_regle)
                                <span class="badge bg-success">✅ Réglée</span>
                            @else
                                <span class="badge bg-warning text-dark">⏳ En attente</span>
                            @endif
                        </td>
                        <td class="text-center">{{ $facture->created_at->format('d/m/Y') }}</td>
                        <td class="text-center">
                            <a href="{{ route('paiement.facture', $facture->id) }}" class="btn btn-sm btn-outline-primary">
                                🔍 Détail
                            </a>

                            @if (!$facture->est_regle)
                                <form action="{{ route('factures.payer', $facture->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        💳 Payer
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Aucune facture trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $factures->withQueryString()->links() }}
    </div>
</div>
@endsection
