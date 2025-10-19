@extends('adminlte::page')

@section('title', 'Liste des ventes')

@section('content_header')
    <h1>Liste des ventes</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped table-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Produit / Service</th>
                <th>Commercial</th>
                <th>Quantité</th>
                <th>Total ({{ config('app.currency_symbol', 'FCFA') }})</th>
                <th>Date de vente</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($ventes as $vente)
                <tr>
                    <td>{{ $vente->id }}</td>
                    <td>{{ $vente->produit->nom ?? 'N/A' }} ({{ $vente->produit->type ?? '' }})</td>
                    <td>{{ $vente->commercial->name ?? 'N/A' }}</td>
                    <td>{{ $vente->quantite }}</td>
                    <td>{{ number_format($vente->total, 2, ',', ' ') }}</td>
                    <td>{{ \Carbon\Carbon::parse($vente->date_vente)->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Aucune vente enregistrée.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center">
        {{ $ventes->links() }}
    </div>
@stop
