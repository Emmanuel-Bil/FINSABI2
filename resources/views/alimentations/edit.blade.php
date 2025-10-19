@extends('adminlte::page')

@section('title', 'Modifier Alimentation')

@section('content_header')
    <h1 class="text-primary">✏️ Modifier une Alimentation</h1>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow">
        <div class="card-header bg-gradient-primary text-white">
            <h4 class="mb-0">Formulaire de modification</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('alimentations.update', $alimentation->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Agent --}}
                <div class="form-group">
                    <label for="user_id">👤 Agent Commercial</label>
                    <select name="user_id" id="user_id" class="form-control" required>
                        <option value="">-- Sélectionner un agent --</option>
                        @foreach($agents as $agent)
                            <option value="{{ $agent->id }}" 
                                {{ $agent->id == $alimentation->user_id ? 'selected' : '' }}>
                                {{ $agent->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Zone --}}
                <div class="form-group mt-3">
                    <label for="zone_id">🌍 Zone</label>
                    <select name="zone_id" id="zone_id" class="form-control" required>
                        <option value="">-- Sélectionner une zone --</option>
                        @foreach($zones as $zone)
                            <option value="{{ $zone->id }}" 
                                {{ $zone->id == $alimentation->zone_id ? 'selected' : '' }}>
                                {{ $zone->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Montant --}}
                <div class="form-group mt-3">
                    <label for="montant_initial">💰 Montant Initial</label>
                    <input type="number" name="montant_initial" id="montant_initial" 
                           class="form-control" value="{{ old('montant_initial', $alimentation->montant_initial) }}" 
                           min="1000" required>
                </div>

                {{-- Description --}}
                <div class="form-group mt-3">
                    <label for="description">📝 Description (optionnelle)</label>
                    <textarea name="description" id="description" class="form-control" rows="2">{{ old('description', $alimentation->description) }}</textarea>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ route('alimentations.index') }}" class="btn btn-secondary">
                        ⬅️ Retour
                    </a>
                    <button type="submit" class="btn btn-primary">
                        💾 Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
@stop
