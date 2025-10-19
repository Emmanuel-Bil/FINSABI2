@extends('adminlte::page')

@section('title', 'Paiement Facture')

@section('content_header')
    <h1>💳 Paiement de la facture N°{{ $facture->id }} ({{ $facture->membre->nom }} {{ $facture->membre->prenom }})</h1>
@stop

@section('content')
    @if(session('success'))
        <x-adminlte-alert theme="success" title="Succès">
            {{ session('success') }}
        </x-adminlte-alert>
    @endif

    @if(session('error'))
        <x-adminlte-alert theme="danger" title="Erreur">
            {{ session('error') }}
        </x-adminlte-alert>
    @endif

    <div class="card">
        <div class="card-body">

            {{-- ✅ Détails facture --}}
            <h4 class="text-primary">🧾 Détails de la facture</h4>
            <ul>
                @foreach($facture->ligneFactures as $ligne)
                    <li>{{ $ligne->description }} : {{ number_format($ligne->montant, 0, ',', ' ') }} F</li>
                @endforeach
            </ul>

            <p><strong>Total à payer :</strong> {{ number_format($facture->montant_total, 0, ',', ' ') }} F</p>

            <hr>

            {{-- ✅ Formulaire de paiement --}}
            <form action="{{ route('paiement.store') }}" method="POST">
                @csrf

                <input type="hidden" name="facture_id" value="{{ $facture->id }}">
                <input type="hidden" name="membre_id" value="{{ $facture->membre_id }}">

                <div class="row">
                    <div class="col-md-4">
                        <x-adminlte-input name="montant" label="Montant payé" type="number" value="{{ $facture->montant_total }}" required />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-select name="mode_paiement" label="Mode de paiement" required>
                            <option value="">-- Choisir --</option>
                            <option value="espèces">Espèces</option>
                            <option value="mobile money">Mobile Money</option>
                            <option value="virement">Virement bancaire</option>
                            <option value="chèque">Chèque</option>
                        </x-adminlte-select>
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-select name="compte_comptable_id" label="Compte Comptable utilisé" required>
                            <option value="">-- Choisir --</option>
                            @foreach($comptes as $compte)
                                <option value="{{ $compte->id }}">{{ $compte->code }} - {{ $compte->intitule }}</option>
                            @endforeach
                        </x-adminlte-select>
                    </div>
                </div>

                <div class="row mt-2">
                    <div class="col-md-4">
                        <x-adminlte-input name="date_paiement" label="Date paiement" type="date" value="{{ now()->format('Y-m-d') }}" required />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="reference" label="N° Référence" value="PAY-{{ now()->format('ymdHis') }}" required />
                    </div>
                    <div class="col-md-4">
                        <x-adminlte-input name="note" label="Note (optionnel)" />
                    </div>
                </div>

                <div class="mt-3">
                    <x-adminlte-button class="btn-success" type="submit" label="💸 Valider le Paiement" />
                </div>
            </form>

        </div>
    </div>
@stop
