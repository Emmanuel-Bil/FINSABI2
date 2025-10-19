@extends('adminlte::page')

@section('title', 'Affecter des zones')

@section('content_header')
    <h1>Affecter des zones à {{ $user->name }}</h1>
@stop

@section('content')
    <form method="POST" action="{{ route('users.zones.update', $user) }}">
        @csrf

        <x-adminlte-select2 name="zones[]" label="Zones à affecter" multiple>
            @foreach ($zones as $zone)
                <option value="{{ $zone->id }}" {{ $user->zones->contains($zone->id) ? 'selected' : '' }}>
                    {{ $zone->code_zone }} - {{ $zone->nom }}
                </option>
            @endforeach
        </x-adminlte-select2>

        <x-adminlte-button label="💾 Enregistrer" theme="success" class="mt-3" type="submit" />
    </form>
@stop
