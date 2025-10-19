@extends('adminlte::page')

@section('title', 'Remboursement Crédit')

@section('content_header')
    <h1>Remboursement du Crédit #{{ $credit->id }}</h1>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8 offset-md-2">

            {{-- Message de succès --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Card de formulaire --}}
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">Formulaire de remboursement</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('remboursements.store', $credit) }}" 
                          method="POST" 
                          id="remboursementForm" 
                          data-credit="{{ $credit->id }}">
                        @csrf

                        {{-- Sélection échéance --}}
                        <div class="form-group mb-3">
                            <label for="numero_echeance">Échéance</label>
                            <select name="numero_echeance" id="numero_echeance" class="form-control" required>
                                <option value="">-- Choisir une échéance --</option>
                                @foreach($echeances as $e)
                                    <option value="{{ $e->numero }}"
                                            data-capital="{{ $e->capital }}"
                                            data-interet="{{ $e->interet }}"
                                            data-montant="{{ $e->montant_echeance }}">
                                        Échéance #{{ $e->numero }} | {{ $e->date_echeance }} 
                                        (Restant : {{ number_format($e->montant_restant, 2, ',', ' ') }} F CFA)
                                    </option>
                                   
                                    

                                   
                                @endforeach
                            </select>
                        </div>

                        {{-- Date paiement --}}
                        <div class="form-group mb-3">
                            <label for="date_paiement">Date de paiement</label>
                            <input type="date" name="date_paiement" id="date_paiement" 
                                   class="form-control" value="{{ now()->toDateString() }}" required>
                        </div>

                        {{-- Montant payé --}}
                        <div class="form-group mb-3">
                            <label for="montant_total">Montant payé</label>
                            <input type="number" step="0.01" name="montant_total" id="montant_total" 
                                   class="form-control" required>
                        </div>

                        {{-- Principal --}}
                        <div class="form-group mb-3">
                            <label for="montant_principal">Montant principal</label>
                            <input type="number" step="0.01" name="montant_principal" id="montant_principal" 
                                   class="form-control" readonly>
                        </div>

                        {{-- Intérêt --}}
                        <div class="form-group mb-3">
                            <label for="montant_interet">Montant intérêt</label>
                            <input type="number" step="0.01" name="montant_interet" id="montant_interet" 
                                   class="form-control" readonly>
                        </div>

                        {{-- Mode de paiement --}}
                        <div class="form-group mb-3">
                            <label for="mode_paiement">Mode de paiement</label>
                            <select name="mode_paiement" id="mode_paiement" class="form-control">
                                <option value="cash">💵 Espece</option>
                                <option value="mobile_money">📱 Mobile Money</option>
                                <option value="cheque">🏦 Chèque</option>
                                <option value="virement">💳 Virement</option>
                            </select>
                        </div>

                        {{-- Référence --}}
                        <div class="form-group mb-3">
                            <label for="reference_paiement">Référence</label>
                            <input type="text" name="reference_paiement" id="reference_paiement" 
                                   class="form-control" placeholder="Générée automatiquement">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Valider le remboursement
                            </button>
                        </div>
                    </form>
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
    const principalInput = document.getElementById('montant_principal');
    const interetInput = document.getElementById('montant_interet');
    const referenceInput = document.getElementById('reference_paiement');
    const remboursementForm = document.getElementById('remboursementForm');
    const creditId = remboursementForm.getAttribute('data-credit');

    echeanceSelect.addEventListener('change', function () {
        let option = this.options[this.selectedIndex];
        let montant = option.getAttribute('data-montant');
        let capital = option.getAttribute('data-capital');
        let interet = option.getAttribute('data-interet');
        let echeance = option.value;

        if (montant) {
            montantInput.value = montant;
        }
        if (capital) {
            principalInput.value = capital;
        }
        if (interet) {
            interetInput.value = interet;
        }
        if (echeance) {
            let timestamp = Date.now();
            referenceInput.value = `REM-${creditId}-${echeance}-${timestamp}`;
        }
    });
});
</script>
@stop
