@extends('adminlte::page')

@section('title', 'Historique des Cotisations')

@section('content_header')
    <h1 class="text-primary text-center">📜 Historique des Cotisations</h1>
@stop

@section('content')
<form method="GET" class="mb-4">
    <div class="row align-items-end">
        <div class="col-md-3">
            <x-adminlte-select name="zone_id" label="Zone">
                <option value="">-- Toutes les zones --</option>
                @foreach($zones as $zone)
                    <option value="{{ $zone->id }}" {{ request('zone_id') == $zone->id ? 'selected' : '' }}>
                        {{ $zone->code_zone }} - {{ $zone->nom }}
                    </option>
                @endforeach
            </x-adminlte-select>
        </div>

        <div class="col-md-2">
            <x-adminlte-input name="date_debut" label="Du" type="date" value="{{ request('date_debut') }}" />
        </div>

        <div class="col-md-2">
            <x-adminlte-input name="date_fin" label="Au" type="date" value="{{ request('date_fin') }}" />
        </div>
        <div class="col-md-2">
            <label>&nbsp;</label>
            <button class="btn btn-primary w-100">🔍 Rechercher</button>
        </div>

        <div class="col-md-3">
            <label>&nbsp;</label>
            <a href="{{ route('cotisations.historique.pdf', [
                'zone_id' => request('zone_id'),
                'date_debut' => request('date_debut'),
                'date_fin' => request('date_fin')
            ]) }}" class="btn btn-outline-dark w-100" target="_blank">
                🖨️ Imprimer PDF
            </a>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <a href="{{ route('cotisations.historique.excel', ['zone_id' => request('zone_id'), 'date_debut' => request('date_debut'), 'date_fin' => request('date_fin')]) }}"
            class="btn btn-outline-success w-100">
                📥 Exporter Excel
            </a>
        </div>

        
    </div>
</form>



<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Membre</th>
                    <th>Compte</th>
                    <th>Zone</th>
                    <th>Montant</th>
                    <th>Commission</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cotisations as $c)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ \Carbon\Carbon::parse($c->date_cotisation)->format('d/m/Y') }}</td>
                    <td>{{ $c->souscription->membre->nom }} {{ $c->souscription->membre->prenom }}</td>
                    <td>{{ $c->souscription->compte->numero_compte }}</td>
                    <td>{{ $c->souscription->tontine->zone->nom ?? 'NC' }}</td>
                    <td>{{ number_format($c->montant, 0, ',', ' ') }} F</td>
                    <td>{{ number_format($c->commission, 0, ',', ' ') }} F</td>
                    <td>
                        <a href="{{ route('cotisations.pdf', $c->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">🖨️ Imprimer</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Aucune cotisation trouvée.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-2">
            {{ $cotisations->withQueryString()->links() }}
        </div>
    </div>
</div>
@stop
