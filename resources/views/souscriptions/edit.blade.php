@extends('adminlte::page')

@section('title', 'Modifier la Souscription')

@section('content_header')
    <h1 class="text-green-600 font-bold text-lg underline italic text-center">Modifier la Souscription</h1>
@stop

@section('content')
<div class="container">
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Erreurs rencontrées :</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('souscriptions.update', $souscription->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="membre_id">Membre</label>
            <select name="membre_id" class="form-control" required>
                <option value="">-- Sélectionner un membre --</option>
                @foreach ($membres as $membre)
                    <option value="{{ $membre->id }}" {{ $membre->id == $souscription->membre_id ? 'selected' : '' }}>
                        {{ $membre->nom }} {{ $membre->prenom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="tontine_id">Tontine</label>
            <select name="tontine_id" class="form-control" required>
                <option value="">-- Sélectionner une tontine --</option>
                @foreach ($tontines as $tontine)
                    <option value="{{ $tontine->id }}" {{ $tontine->id == $souscription->tontine_id ? 'selected' : '' }}>
                        {{ $tontine->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="date_souscription">Date de souscription</label>
            <input type="date" name="date_souscription" class="form-control" value="{{ $souscription->date_souscription->format('Y-m-d') }}" required>
        </div>

        <div class="form-group">
            <label for="mise_personnalisee">Mise personnalisée (facultatif)</label>
            <input type="number" name="mise_personnalisee" class="form-control" step="0.01" value="{{ $souscription->mise_personnalisee }}">
        </div>

        <button type="submit" class="btn btn-primary mt-3">💾 Enregistrer les modifications</button>
        <a href="{{ route('souscriptions.index') }}" class="btn btn-secondary mt-3">↩️ Retour</a>
    </form>
</div>
@stop
