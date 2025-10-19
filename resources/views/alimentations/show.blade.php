@extends('adminlte::page')

@section('title', 'Détails Alimentation')

@section('content_header')
    <h1 class="text-primary">👁️ Détails de l’Alimentation</h1>
@stop

@section('content')
    <div class="card shadow">
        <div class="card-header bg-gradient-primary text-white">
            <h4 class="mb-0">Informations</h4>
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Agent Commercial</th>
                    <td>{{ $alimentation->user->name ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Zone</th>
                    <td>{{ $alimentation->zone->nom ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <th>Montant Initial</th>
                    <td><strong>{{ number_format($alimentation->montant_initial, 0, ',', ' ') }} FCFA</strong></td>
                </tr>
                <tr>
                    <th>Montant Restant</th>
                    <td><strong>{{ number_format($alimentation->montant_restant, 0, ',', ' ') }} FCFA</strong></td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $alimentation->description ?? 'Aucune' }}</td>
                </tr>
                <tr>
                    <th>Date de création</th>
                    <td>{{ $alimentation->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            </table>
        </div>
        <div class="card-footer text-end">
            <a href="{{ route('alimentations.index') }}" class="btn btn-secondary">⬅️ Retour</a>
            <a href="{{ route('alimentations.edit', $alimentation->id) }}" class="btn btn-warning">✏️ Modifier</a>
        </div>
    </div>
@stop
