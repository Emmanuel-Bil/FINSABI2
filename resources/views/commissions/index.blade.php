@extends('adminlte::page')

@section('title', 'Commissions')

@section('content_header')
    <h1 class="text-primary text-center">💼 Rapport des Commissions</h1>
@stop

@section('content')
<form method="GET" class="mb-3">
    <div class="row">
        <div class="col-md-3">
            <x-adminlte-select name="zone_id" label="Zone">
                <option value="">-- Toutes les zones --</option>
                @foreach($zones as $zone)
                    <option value="{{ $zone->id }}" {{ request('zone_id') == $zone->id ? 'selected' : '' }}>
                        {{ $zone->nom }}
                    </option>
                @endforeach
            </x-adminlte-select>
        </div>

        <div class="col-md-3">
            <x-adminlte-select name="commercial_id" label="Commercial">
                <option value="">-- Tous --</option>
                @foreach($commerciaux as $c)
                    <option value="{{ $c->id }}" {{ request('commercial_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </x-adminlte-select>
        </div>

        <div class="col-md-2">
            <x-adminlte-input name="date_debut" label="Date début" type="date" value="{{ request('date_debut') }}" />
        </div>

        <div class="col-md-2">
            <x-adminlte-input name="date_fin" label="Date fin" type="date" value="{{ request('date_fin') }}" />
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button class="btn btn-primary w-100">🔍 Rechercher</button>
        </div>
    </div>
</form>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead class="bg-light">
                <tr>
                    <th>#</th>
                    <th>Date</th>
                    <th>Commercial</th>
                    <th>Membre</th>
                    <th>Compte</th>
                    <th>Zone</th>
                    <th>Commission</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @forelse($cotisations as $c)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($c->date_cotisation)->format('d/m/Y') }}</td>
                        <td>{{ $c->commercial->name ?? 'N/A' }}</td>
                        <td>{{ $c->souscription->membre->nom }} {{ $c->souscription->membre->prenom }}</td>
                        <td>{{ $c->souscription->compte->numero_compte }}</td>
                        <td>{{ $c->souscription->tontine->zone->nom ?? '' }}</td>
                        <td>{{ number_format($c->commission, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @php $total += $c->commission; @endphp
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Aucune commission trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="6" class="text-end">Total général :</th>
                    <th>{{ number_format($total, 0, ',', ' ') }} FCFA</th>
                </tr>
            </tfoot>
        </table>

        <div class="mt-3">
            {{ $cotisations->withQueryString()->links() }}
        </div>
    </div>
</div>
@stop
