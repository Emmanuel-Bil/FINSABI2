@extends('adminlte::page')

@section('title', 'Dépôts Épargne')

@section('content_header')
    <h1 class="text-center text-primary">💰 Dépôts sur Comptes Épargne</h1>
@stop

@section('content')
@if(session('success'))
    <x-adminlte-alert theme="success" title="Succès" dismissable>
        {{ session('success') }}
    </x-adminlte-alert>
@endif

<div class="card shadow">
    <div class="card-body">
        <form method="POST" action="{{ route('depots.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-4">
                    <x-adminlte-select name="compte_id" label="🔎 Compte épargne" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach ($comptes as $compte)
                            <option value="{{ $compte->id }}">
                                {{ $compte->numero_compte }} - {{ $compte->membre->nom ?? '' }} {{ $compte->membre->prenom ?? '' }}
                            </option>
                        @endforeach
                    </x-adminlte-select>
                </div>

                <div class="col-md-3">
                    <x-adminlte-input name="montant" label="💸 Montant" type="number" min="100" required />
                </div>

                <div class="col-md-4">
                    <x-adminlte-input name="motif" label="📝 Motif (optionnel)" />
                </div>

                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">💾 Déposer</button>
                </div>
            </div>
        </form>
    </div>
</div>
@stop
