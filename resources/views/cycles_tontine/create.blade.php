@extends('adminlte::page')

@section('title', 'Nouveau Cycle Tontine')

@section('content_header')
    <h1 class="text-primary text-center">🔁 Création d’un Nouveau Cycle</h1>
@stop

@section('content')
    <x-adminlte-alert theme="info" title="Info">
        Un cycle contient au maximum 31 positions. Vous créez ici un nouveau cycle pour permettre la suite des cotisations.
    </x-adminlte-alert>

    <form action="{{ route('cycles-tontine.store') }}" method="POST">
        @csrf

        <x-adminlte-select name="zone_id" label="Zone" required>
            @foreach ($zones as $zone)
                <option value="{{ $zone->id }}" {{ $zoneId == $zone->id ? 'selected' : '' }}>
                    {{ $zone->code_zone }} - {{ $zone->nom }}
                </option>
            @endforeach
        </x-adminlte-select>

        <x-adminlte-input name="date_debut" label="📅 Date Début" type="date" required />
        <x-adminlte-input name="date_fin" label="📅 Date Fin" type="date" required />

        <x-adminlte-input name="code_cycle" label="🆔 Code Cycle" placeholder="EX: CT0725-ZONE1" required />

        <div class="text-end mt-3">
            <x-adminlte-button label="Créer le Cycle" theme="primary" icon="fas fa-plus-circle" />
        </div>
    </form>
@stop
