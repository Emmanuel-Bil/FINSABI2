@extends('adminlte::page')

@section('title', 'Suivi des Commissions')

@section('content_header')
    <h1 class="text-primary text-center">📊 Suivi des Commissions par Commercial</h1>
@stop

@section('content')

<form method="GET" class="row mb-3">
    <div class="col-md-4">
        <x-adminlte-select name="zone_id" label="Zone">
            <option value="">-- Toutes les zones --</option>
            @foreach($zones as $z)
                <option value="{{ $z->id }}" {{ request('zone_id') == $z->id ? 'selected' : '' }}>
                    {{ $z->code_zone }} - {{ $z->nom }}
                </option>
            @endforeach
        </x-adminlte-select>
    </div>
    <div class="col-md-4">
        <x-adminlte-select name="commercial_id" label="Commercial">
            <option value="">-- Tous --</option>
            @foreach($commerciaux as $c)
                <option value="{{ $c->id }}" {{ request('commercial_id') == $c->id ? 'selected' : '' }}>
                    {{ $c->name }}
                </option>
            @endforeach
        </x-adminlte-select>
    </div>
    <div class="col-md-3">
        <x-adminlte-input name="mois" label="Mois" type="month" value="{{ request('mois') }}" />
    </div>
    <div class="col-md-1 d-flex align-items-end">
        <button class="btn btn-primary w-100">🔍</button>
    </div>
</form>

<div class="card shadow">
    <div class="card-body table-responsive">
        <table class="table table-bordered table-sm">
            <thead>
                <tr class="table-secondary">
                    <th>#</th>
                    <th>Commercial</th>
                    <th>Nombre de cotisations</th>
                    <th>Total commission</th>
                </tr>
            </thead>
            <tbody>
                @forelse($stats as $i => $s)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $s->commercial->name ?? 'N/A' }}</td>
                        <td>{{ $s->nombre_cotisations }}</td>
                        <td>{{ number_format($s->total_commission, 0, ',', ' ') }} FCFA</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Aucune donnée trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
