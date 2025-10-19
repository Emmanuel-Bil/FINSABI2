@extends('adminlte::page')

@section('title', 'Liste des crédits')

@section('content_header')
    <h1 class="text-bold">📑 Liste des crédits</h1>
@stop

@section('content')
    {{-- Messages flash --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <a href="{{ route('credits.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Nouveau crédit
    </a>

    <div class="card shadow">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>N° dossier</th>
                        <th>Emprunteur</th>
                        <th>Montant</th>
                        <th>Taux (%)</th>
                        <th>Durée (mois)</th>
                        <th>Statut</th>
                        <th width="270">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($credits as $credit)
                        <tr>
                            <td>{{ $credit->numero_dossier }}</td>
                            <td>{{ $credit->membre?->nom ?? $credit->membreMoral?->raison_sociale }}</td>
                            <td>{{ number_format($credit->montant_demande, 0, ',', ' ') }} F</td>
                            <td>{{ $credit->taux_interet }}</td>
                            <td>{{ $credit->duree }}</td>
                            <td>
                                <span class="badge 
                                    @if($credit->statut=='en_cours') bg-info
                                    @elseif($credit->statut=='solde') bg-success
                                    @elseif($credit->statut=='retard') bg-warning
                                    @elseif($credit->statut=='en_attente') bg-secondary
                                    @else bg-danger @endif">
                                    {{ ucfirst($credit->statut) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('credits.show', $credit) }}" class="btn btn-sm btn-info" title="Détails">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('credits.edit', $credit) }}" class="btn btn-sm btn-warning" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Lien vers Amortissement --}}
                                <a href="{{ route('credits.amortissement', $credit) }}" class="btn btn-sm btn-secondary" title="Échéancier">
                                    <i class="fas fa-calendar-alt"></i> Amortissement
                                </a>

                                {{-- Nouveau bouton : Rembourser --}}
                                @if($credit->statut === 'en_cours')
                                    <a href="{{ route('remboursements.create', $credit) }}" 
                                    class="btn btn-sm btn-success" 
                                    title="Effectuer un remboursement">
                                        <i class="fas fa-hand-holding-usd"></i> Rembourser
                                    </a>
                                @endif

                                @if($credit->statut === 'en_attente')
                                    <a href="{{ route('credits.debloquer.show', $credit) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-unlock"></i> Débloquer
                                    </a>
                                @endif

                                <form action="{{ route('credits.destroy', $credit) }}" method="POST" style="display:inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Supprimer ce crédit ?')" 
                                            class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Aucun crédit enregistré.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">
                {{ $credits->links() }}
            </div>
        </div>
    </div>
@stop
