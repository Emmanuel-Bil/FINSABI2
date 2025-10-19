@extends('adminlte::page')

@section('title', 'Liste des Alimentations')

@section('content_header')
    <h1 class="text-primary text-center">📦 Liste des Alimentations</h1>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="text-end mb-3">
        <a href="{{ route('alimentations.create') }}" class="btn btn-primary">➕ Nouvelle Alimentation</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-gradient-dark text-white">📃 Historique des alimentations</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr class="bg-light">
                        <th>#</th>
                        <th>Agent</th>
                        <th>Zone</th>
                        <th>Montant initial</th>
                        <th>Montant restant</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($alimentations as $alimentation)
                        <tr>
                            <td>{{ $alimentation->id }}</td>
                            <td>{{ $alimentation->user->name }}</td>
                            <td>{{ $alimentation->zone->nom }}</td>
                            <td>{{ number_format($alimentation->montant_initial, 0, ',', ' ') }} FCFA</td>
                            <td>{{ number_format($alimentation->montant_restant, 0, ',', ' ') }} FCFA</td>
                            <td>{{ $alimentation->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('alimentations.show', $alimentation->id) }}" class="btn btn-info btn-sm">
                                    👁️ Voir
                                </a>
                                <a href="{{ route('alimentations.edit', $alimentation->id) }}" class="btn btn-warning btn-sm">
                                    ✏️ Modifier
                                </a>
                                <a href="{{ route('alimentations.recu', $alimentation->id) }}" target="_blank" class="btn btn-secondary btn-sm">
                                    🖨️ Imprimer
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Aucune alimentation enregistrée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-2">
                {{ $alimentations->links() }}
            </div>
        </div>
    </div>
@stop
