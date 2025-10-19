@extends('adminlte::page')

@section('title', 'Remboursement Crédit')

@section('content_header')
    <h1 class="text-bold text-primary">
        <i class="fas fa-hand-holding-usd"></i> Remboursement du Crédit #{{ $credit->id }}
    </h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">

        {{-- Résumé du crédit --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-secondary text-white">
                <h3 class="card-title"><i class="fas fa-info-circle"></i> Résumé du crédit</h3>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <p class="text-muted mb-1">Montant initial</p>
                        <h5 class="fw-bold text-primary">
                            {{ number_format($credit->montant_demande + $credit->montant_interet, 2, ',', ' ') }} F CFA
                        </h5>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-1">Déjà remboursé</p>
                        <h5 class="fw-bold text-success">
                            {{ number_format($credit->remboursements->sum('montant_total'), 2, ',', ' ') }} F CFA
                        </h5>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-1">Reste dû</p>
                        <h5 class="fw-bold text-danger">
                            {{ number_format(($credit->montant_demande + $credit->montant_interet) - $credit->remboursements->sum('montant_total'), 2, ',', ' ') }} F CFA
                        </h5>
                    </div>
                    <div class="col-md-3">
                        <p class="text-muted mb-1">Échéances</p>
                        <h5 class="fw-bold text-dark">
                            {{ $echeances->count() }}
                        </h5>
                    </div>
                </div>

                {{-- Progression remboursement --}}
                @php
                    $total = $credit->montant_demande + $credit->montant_interet;
                    $rembourse = $credit->remboursements->sum('montant_total');
                    $pourcentage = $total > 0 ? round(($rembourse / $total) * 100) : 0;
                @endphp
                <div class="mt-4">
                    <p class="text-muted mb-1">
                        Progression du remboursement : <span class="fw-bold">{{ $pourcentage }}%</span>
                    </p>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar 
                            @if($pourcentage < 50) bg-danger 
                            @elseif($pourcentage < 100) bg-warning 
                            @else bg-success @endif"
                            role="progressbar"
                            style="width: {{ $pourcentage }}%;"
                            aria-valuenow="{{ $pourcentage }}" aria-valuemin="0" aria-valuemax="100">
                            {{ $pourcentage }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Messages flash --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-times-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Formulaire de remboursement --}}
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title"><i class="fas fa-edit"></i> Formulaire de remboursement</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('remboursements.store', $credit) }}" 
                      method="POST" id="remboursementForm" data-credit="{{ $credit->id }}">
                    @csrf

                    {{-- Sélection échéance --}}
                    <div class="form-group mb-3">
                        <label for="numero_echeance" class="fw-bold">Échéance</label>
                        <select name="numero_echeance" id="numero_echeance" class="form-control" required>
                            <option value="">-- Choisir une échéance --</option>
                            @foreach($echeances as $e)
                                <option value="{{ $e->numero }}" data-montant="{{ $e->montant_total }}">
                                    Échéance #{{ $e->numero }} | {{ $e->date_echeance }} → 
                                    {{ number_format($e->montant_total, 2, ',', ' ') }} F CFA
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Date paiement --}}
                    <div class="form-group mb-3">
                        <label for="date_paiement" class="fw-bold">Date de paiement</label>
                        <input type="date" name="date_paiement" id="date_paiement" 
                               class="form-control" value="{{ now()->toDateString() }}" required>
                    </div>

                    {{-- Montant payé --}}
                    <div class="form-group mb-3">
                        <label for="montant_total" class="fw-bold">Montant payé</label>
                        <input type="number" step="0.01" name="montant_total" id="montant_total" 
                               class="form-control bg-light" readonly required>
                    </div>

                    {{-- Mode paiement --}}
                    <div class="form-group mb-3">
                        <label for="mode_paiement" class="fw-bold">Mode de paiement</label>
                        <select name="mode_paiement" id="mode_paiement" class="form-control">
                            <option value="cash">💵 Espèces</option>
                            <option value="mobile_money">📱 Mobile Money</option>
                            <option value="cheque">🏦 Chèque</option>
                            <option value="virement">💳 Virement</option>
                        </select>
                    </div>

                    {{-- Référence --}}
                    <div class="form-group mb-3">
                        <label for="reference_paiement" class="fw-bold">Référence</label>
                        <input type="text" name="reference_paiement" id="reference_paiement" 
                               class="form-control bg-light" placeholder="Générée automatiquement">
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-check-circle"></i> Valider le remboursement
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Historique des paiements --}}
        <div class="card mt-4 shadow">
            <div class="card-header bg-info text-white">
                <h3 class="card-title"><i class="fas fa-history"></i> Historique des paiements</h3>
            </div>
            <div class="card-body p-0">
                @if($credit->remboursements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-striped table-bordered mb-0">
                            <thead class="table-light">
                                <tr class="text-center">
                                    <th>#</th>
                                    <th>Échéance</th>
                                    <th>Date paiement</th>
                                    <th>Montant payé</th>
                                    <th>Mode</th>
                                    <th>Référence</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($credit->remboursements as $r)
                                    <tr class="text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>Échéance #{{ $r->numero_echeance }}</td>
                                        <td>{{ \Carbon\Carbon::parse($r->date_paiement)->format('d/m/Y') }}</td>
                                        <td class="fw-bold text-success">
                                            {{ number_format($r->montant_total, 2, ',', ' ') }} F CFA
                                        </td>
                                        <td>
                                            @switch($r->mode_paiement)
                                                @case('cash') 💵 Espèces @break
                                                @case('mobile_money') 📱 Mobile Money @break
                                                @case('cheque') 🏦 Chèque @break
                                                @case('virement') 💳 Virement @break
                                                @default {{ ucfirst($r->mode_paiement) }}
                                            @endswitch
                                        </td>
                                        <td>{{ $r->reference_paiement }}</td>
                                        <td>
                                            @if($r->statut === 'valide')
                                                <span class="badge bg-success"><i class="fas fa-check"></i> Validé</span>
                                            @else
                                                <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> En attente</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-center text-muted m-3">
                        <i class="fas fa-info-circle"></i> Aucun paiement effectué pour ce crédit.
                    </p>
                @endif
            </div>
        </div>

    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const echeanceSelect = document.getElementById('numero_echeance');
    const montantInput = document.getElementById('montant_total');
    const referenceInput = document.getElementById('reference_paiement');
    const remboursementForm = document.getElementById('remboursementForm');
    const creditId = remboursementForm.getAttribute('data-credit');

    echeanceSelect.addEventListener('change', function () {
        let option = this.options[this.selectedIndex];
        let montant = option.getAttribute('data-montant');
        let echeance = option.value;

        if (montant) {
            montantInput.value = montant;
        }
        if (echeance) {
            let timestamp = Date.now();
            referenceInput.value = `REM-${creditId}-${echeance}-${timestamp}`;
        }
    });
});
</script>
@stop
