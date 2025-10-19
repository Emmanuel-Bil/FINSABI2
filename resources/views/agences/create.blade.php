@extends('adminlte::page')

@section('title', 'Nouvelle Agence')

@section('content_header')
    <h1 class="text-center text-primary">
        ➕ Nouvelle Agence
    </h1>
@stop

@section('content')
<div class="d-flex justify-content-center">
    <div class="card shadow rounded p-4" style="min-width: 400px; max-width: 500px; width: 100%;">
        <form method="POST" action="{{ route('agences.store') }}">
            @csrf

            <div class="form-group">
                <label for="nom">Nom de l'agence</label>
                <input type="text" name="nom" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="adresse">Adresse</label>
                <input type="text" name="adresse" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="compte_comptable_id">Compte Comptable (optionnel)</label>
                <select name="compte_comptable_id" class="form-control">
                    <option value="">-- Aucun --</option>
                    @foreach($comptes as $compte)
                        <option value="{{ $compte->id }}">
                            {{ $compte->numero }} - {{ $compte->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success mr-2">✅ Enregistrer</button>
                <a href="{{ route('agences.index') }}" class="btn btn-secondary">↩️ Retour</a>
            </div>
        </form>
    </div>
</div>
@stop
