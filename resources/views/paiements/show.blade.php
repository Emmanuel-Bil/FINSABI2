@extends('adminlte::page')

@section('title', 'Paiement de Facture')

@section('content_header')
    <h1>💰 Paiement - Facture #{{ $facture->id }}</h1>
@stop

@section('content')

{{-- ✅ Infos Facture --}}
<div class="card">
    <div class="card-header bg-info">Informations Facture</div>
    <div class="card-body">
        <p><strong>Membre :</strong> 
            @if($facture->membre)
                {{ $facture->membre->nom }} {{ $facture->membre->prenom }}
            @elseif($facture->membreMoral)
                {{ $facture->membreMoral->raison_sociale ?? $facture->membreMoral->nom }}
            @else
                Non défini
            @endif
        </p>
        <p><strong>Numéro de compte :</strong> {{ $facture->compte->numero_compte ?? 'N/A' }}</p>
        <p><strong>Montant total :</strong> {{ number_format($facture->montant_total, 0, ',', ' ') }} F</p>
        <p><strong>Statut :</strong> 
            @if($facture->est_regle)
                <span class="badge bg-success">Payée</span>
            @else
                <span class="badge bg-warning">En attente</span>
            @endif
        </p>
    </div>
</div>

{{-- ✅ Liste des paiements --}}
@if($paiements->count())
    <div class="card mt-3">
        <div class="card-header bg-primary">📄 Paiements déjà effectués</div>
        <div class="card-body p-0">
            <table class="table table-striped m-0">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Montant</th>
                        <th>Mode</th>
                        <th>Référence</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($paiements as $p)
                        <tr>
                            <td>{{ $p->date_paiement }}</td>
                            <td>{{ number_format($p->montant, 0, ',', ' ') }} F</td>
                            <td>{{ ucfirst($p->mode_paiement) }}</td>
                            <td>{{ $p->reference }}</td>
                            <td>{{ $p->note }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- ✅ Formulaire de nouveau paiement --}}
@if(!$facture->est_regle)
    <div class="card mt-3">
        <div class="card-header bg-success">💳 Enregistrer un nouveau paiement</div>
        <div class="card-body">
            <form method="POST" action="{{ route('paiements.store') }}">
                @csrf
                <input type="hidden" name="facture_id" value="{{ $facture->id }}">

                {{-- Si membre physique --}}
                @if($facture->membre_id)
                    <input type="hidden" name="membre_id" value="{{ $facture->membre_id }}">
                @endif

                {{-- Si membre moral --}}
                @if($facture->membre_moral_id)
                    <input type="hidden" name="membre_moral_id" value="{{ $facture->membre_moral_id }}">
                @endif

                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-input name="date_paiement" label="Date" type="date" required />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="montant" label="Montant (F)" type="number" min="0" required />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="reference" label="Référence" value="(générée automatiquement)" readonly disabled />
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-select name="mode_paiement" label="Mode de paiement" required>
                            <option value="especes">Espèces</option>
                            <option value="mobile">Mobile Money</option>
                            <option value="virement">Virement bancaire</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-select name="compte_comptable_id" label="Compte Comptable" required>
                            <option value="">-- Choisir --</option>
                            @foreach($comptes_comptables as $cpt)
                                <option value="{{ $cpt->id }}">{{ $cpt->numero }} - {{ $cpt->libelle }}</option>
                            @endforeach
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="note" label="Note (optionnel)" />
                    </div>
                </div>

                <x-adminlte-button label="💾 Enregistrer Paiement" class="btn-success mt-3" type="submit" />
            </form>
        </div>
    </div>
@endif

@stop
