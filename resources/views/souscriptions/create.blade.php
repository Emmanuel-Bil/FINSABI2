@extends('adminlte::page')

@section('title', 'Nouvelle Souscription')

@section('content_header')
    <h1>📝 Nouvelle Souscription à une Tontine</h1>
@stop

@section('content')

    {{-- ✅ Alertes de succès ou d’erreur --}}
    @if(session('success'))
        <x-adminlte-alert theme="success" title="Succès">
            {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if($errors->any())
        <x-adminlte-alert theme="danger" title="Erreurs de validation">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-adminlte-alert>
    @endif

    {{-- ✅ Formulaire --}}
    <form action="{{ route('souscriptions.store') }}" method="POST">
        @csrf

        {{-- 🔹 Sélection du membre et de la tontine --}}
        <div class="row">
            <div class="col-md-6">
                <x-adminlte-select2 name="membre_id" label="👤 Membre" required>
                    <option value="">-- Choisir un membre --</option>
                    @foreach($membres as $membre)
                        <option value="{{ $membre->id }}">{{ $membre->nom }} {{ $membre->prenom }}</option>
                    @endforeach
                </x-adminlte-select2>
            </div>

            <div class="col-md-6">
                <x-adminlte-select2 name="tontine_id" label="💰 Tontine" required>
                    <option value="">-- Choisir une tontine --</option>
                    @foreach($tontines as $tontine)
                        <option value="{{ $tontine->id }}">{{ $tontine->nom }}</option>
                    @endforeach
                </x-adminlte-select2>
            </div>
        </div>

        {{-- 🔹 Date + Mise personnalisée --}}
        <div class="row mt-3">
            <div class="col-md-6">
                <x-adminlte-input name="date_souscription" label="📅 Date de souscription" type="date" required />
            </div>

            <div class="col-md-6">
                <x-adminlte-input 
                    name="mise_personnalisee" 
                    label="💵 Mise personnalisée (optionnel)" 
                    type="number" 
                    placeholder="Ex: 5000" 
                    min="100"
                />
                <small class="text-muted">Laisser vide si le montant est prédéfini dans la tontine</small>
            </div>
        </div>

        {{-- 🔘 Boutons --}}
        <div class="mt-4">
            <x-adminlte-button class="btn-primary" label="✅ Enregistrer la souscription" type="submit" />
            <a href="{{ route('souscriptions.index') }}" class="btn btn-secondary ml-2">↩️ Retour à la liste</a>
        </div>
    </form>
@stop
