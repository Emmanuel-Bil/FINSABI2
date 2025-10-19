@extends('adminlte::page')

@section('title', 'Détails du Crédit')

@section('content_header')
    <h1 class="text-primary text-center">📑 Détails du Crédit</h1>
@stop

@section('content')
<div class="container">

    {{-- Bloc Informations Membre --}}
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">👤 Informations Membre</h5>
        </div>
        <div class="card-body">
            @if($credit->membre)
                <p><strong>Nom :</strong> {{ $credit->membre->nom }}</p>
                <p><strong>Prénom :</strong> {{ $credit->membre->prenom }}</p>
                <p><strong>Contact :</strong> {{ $credit->membre->telephone ?? 'N/A' }}</p>
                <p><strong>Email :</strong> {{ $credit->membre->email ?? 'N/A' }}</p>
            @elseif($credit->membreMoral)
                <p><strong>Raison Sociale :</strong> {{ $credit->membreMoral->raison_sociale }}</p>
                <p><strong>Responsable :</strong> {{ $credit->membreMoral->responsable }}</p>
                <p><strong>Contact :</strong> {{ $credit->membreMoral->telephone ?? 'N/A' }}</p>
                <p><strong>Email :</strong> {{ $credit->membreMoral->email ?? 'N/A' }}</p>
            @else
                <p class="text-muted">Aucun membre associé</p>
            @endif
        </div>
    </div>

    {{-- Bloc Informations Compte --}}
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">🏦 Informations Compte</h5>
        </div>
        <div class="card-body">
            @if($credit->compte)
                <p><strong>Numéro de compte :</strong> {{ $credit->compte->numero_compte }}</p>
                <p><strong>Type :</strong> {{ $credit->compte->type }}</p>
                <p><strong>Solde :</strong> {{ number_format($credit->compte->solde, 0, ',', ' ') }} FCFA</p>
            @else
                <p class="text-muted">Aucun compte associé</p>
            @endif
        </div>
    </div>

    {{-- Bloc Détails du Crédit --}}
    <div class="card mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">💰 Détails du Crédit</h5>
        </div>
        <div class="card-body">
            <p><strong>Montant :</strong> {{ number_format($credit->montant_demande, 0, ',', ' ') }} FCFA</p>
            <p><strong>Taux d’intérêt :</strong> {{ $credit->taux }} %</p>
            <p><strong>Durée :</strong> {{ $credit->duree }} mois</p>
            <p><strong>Date d’octroi :</strong> {{ $credit->date_octroi }}</p>
            <p><strong>Échéance :</strong> {{ $credit->date_echeance }}</p>
            <p><strong>Statut :</strong> 
                <span class="badge bg-{{ $credit->statut == 'approuvé' ? 'success' : 'secondary' }}">
                    {{ ucfirst($credit->statut) }}
                </span>
            </p>
        </div>
    </div>

    {{-- Bloc Garanties & Cautions & Assurances --}}
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">🛡 Garanties, Cautions & Assurances</h5>
        </div>
        <div class="card-body">
            {{-- Garanties --}}
            <h6>📌 Garanties</h6>
            @if($credit->garanties->count() > 0)
                <ul>
                    @foreach($credit->garanties as $garantie)
                        <li>{{ $garantie->type }} - {{ $garantie->valeur }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Aucune garantie enregistrée</p>
            @endif

            {{-- Cautions --}}
            <h6 class="mt-3">📌 Cautions</h6>
            @if($credit->cautions->count() > 0)
                <ul>
                    @foreach($credit->cautions as $caution)
                        <li>{{ $caution->nom }} ({{ $caution->relation }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Aucune caution enregistrée</p>
            @endif

            {{-- Assurances --}}
            <h6 class="mt-3">📌 Assurances</h6>
            @if($credit->assurances->count() > 0)
                <ul>
                    @foreach($credit->assurances as $assurance)
                        <li>{{ $assurance->compagnie }} - {{ $assurance->numero_police }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Aucune assurance enregistrée</p>
            @endif
        </div>
    </div>

    {{-- Bouton retour --}}
    <a href="{{ route('credits.index') }}" class="btn btn-secondary">⬅ Retour à la liste</a>

</div>
@stop
