@extends('adminlte::page')

@section('title', 'Affectation Zones')

@section('content_header')
    <h1 class="text-center">📍 Affecter des Zones aux Commerciaux</h1>
@stop

@section('content')
    @foreach ($commerciaux as $user)
        <div class="card mb-4 shadow">
            <div class="card-header bg-primary text-white">
                {{ $user->name }} ({{ $user->email }})
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('affectations.store', $user) }}">
                    @csrf
                    <x-adminlte-select2 name="zones[]" label="Zones à affecter" multiple>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}"
                                {{ $user->zones->contains($zone->id) ? 'selected' : '' }}>
                                {{ $zone->code_zone }} - {{ $zone->nom }}
                            </option>
                        @endforeach
                    </x-adminlte-select2>

                    <div class="text-end mt-3">
                        <x-adminlte-button label="💾 Enregistrer" theme="success" type="submit" />
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@stop
