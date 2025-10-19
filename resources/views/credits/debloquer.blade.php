@extends('adminlte::page')

@section('title', "Déblocage du crédit $credit->numero_dossier")

@section('content_header')
    <h1>💳 Déblocage du crédit {{ $credit->numero_dossier }}</h1>
@stop

@section('content')
    <div class="card shadow">
        <div class="card-body">
            <h4 class="mb-3">📌 Informations du crédit</h4>
            <ul class="list-unstyled">
                <li><b>Emprunteur :</b> {{ $credit->membre?->nom ?? $credit->membreMoral?->raison_sociale }}</li>
                <li><b>Montant demandé :</b> {{ number_format($credit->montant_demande, 0, ',', ' ') }} F</li>
                <li><b>Taux :</b> {{ $credit->taux_interet }} %</li>
                <li><b>Durée :</b> {{ $credit->duree }} mois</li>
                <li><b>Compte lié :</b> {{ $credit->compte?->numero ?? '⚠️ Non lié' }}</li>
                <li><b>Statut :</b> <span class="badge bg-{{ $credit->statut === 'en_attente' ? 'warning' : 'success' }}">
                    {{ ucfirst($credit->statut) }}
                </span></li>
            </ul>

            <hr>

            @if($credit->statut === 'en_attente')
                <form method="POST" action="{{ route('credits.debloquer', $credit->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-success"
                        onclick="return confirm('⚠️ Voulez-vous vraiment débloquer ce crédit ?')">
                        ✅ Débloquer le crédit
                    </button>
                    <a href="{{ route('credits.index') }}" class="btn btn-secondary">⬅️ Retour</a>
                </form>
            @else
                <div class="alert alert-info mt-3">
                    Ce crédit n’est plus en attente de déblocage.
                </div>
                <a href="{{ route('credits.index') }}" class="btn btn-primary">⬅️ Retour à la liste</a>
            @endif
        </div>
    </div>
@stop
