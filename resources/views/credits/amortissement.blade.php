@extends('adminlte::page')

@section('title', "Amortissement du crédit {$credit->numero_dossier}")

@section('content_header')
    <h1 class="text-bold">
        📑 Tableau d’amortissement — Crédit {{ $credit->numero_dossier }}
    </h1>
@endsection

@section('content')
<div class="card shadow">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Échéancier</h3>
    </div>
    <div class="card-body">
        @if($credit->echeanciers->count() > 0)
            <table class="table table-bordered table-striped table-sm align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Date échéance</th>
                        <th class="text-end">Capital</th>
                        <th class="text-end">Intérêt</th>
                        <th class="text-end">Mensualité</th>
                        <th class="text-end">Capital restant</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $totalCapital = 0;
                        $totalInteret = 0;
                        $totalMensualite = 0;
                    @endphp

                    @foreach($credit->echeanciers as $echeance)
                        @php
                            $totalCapital += $echeance->capital;
                            $totalInteret += $echeance->interet;
                            $totalMensualite += $echeance->montant_echeance;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $echeance->numero }}</td>
                            <td class="text-center">
                                {{ \Carbon\Carbon::parse($echeance->date_echeance)->format('d/m/Y') }}
                            </td>
                            <td class="text-end">{{ number_format($echeance->capital, 2, ',', ' ') }}</td>
                            <td class="text-end">{{ number_format($echeance->interet, 2, ',', ' ') }}</td>
                            <td class="text-end fw-bold text-primary">
                                {{ number_format($echeance->montant_echeance, 2, ',', ' ') }}
                            </td>
                            <td class="text-end">{{ number_format($echeance->montant_restant, 2, ',', ' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-secondary fw-bold">
                    <tr>
                        <td colspan="2" class="text-center">TOTAL</td>
                        <td class="text-end">{{ number_format($totalCapital, 2, ',', ' ') }}</td>
                        <td class="text-end">{{ number_format($totalInteret, 2, ',', ' ') }}</td>
                        <td class="text-end text-primary">{{ number_format($totalMensualite, 2, ',', ' ') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        @else
            <div class="alert alert-warning d-flex justify-content-between align-items-center">
                <span>⚠️ Aucune échéance générée pour ce crédit.</span>
                <a href="{{ route('credits.generateEcheancier', $credit->id) }}" class="btn btn-sm btn-primary">
                    ➕ Générer l’échéancier
                </a>
            </div>
        @endif

        <div class="mt-3">
            <a href="{{ route('credits.index') }}" class="btn btn-secondary">
                ⬅ Retour à la liste des crédits
            </a>
        </div>
    </div>
</div>
@endsection
