@extends('adminlte::page')

@section('title', 'Ouverture de Compte')

@section('content_header')
    <h1 class="text-primary font-weight-bold">📘 Ouverture de Compte : {{ $membre->nom }} {{ $membre->prenom }}</h1>
@stop

@section('content')
<form method="POST" action="{{ route('ouverture.compte.store') }}">
    @csrf

    {{-- 🔴 Erreurs de validation --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $msg)
                    <li>{{ $msg }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🔒 Identifiant membre caché --}}
    <input type="hidden" name="membre_id" value="{{ $membre->id }}">

    {{-- ✅ Informations du membre --}}
    <div class="row">
        <div class="col-md-6">
            <x-adminlte-input name="nom" label="Nom" value="{{ $membre->nom }}" readonly />
        </div>
        <div class="col-md-6">
            <x-adminlte-input name="prenom" label="Prénom" value="{{ $membre->prenom }}" readonly />
        </div>
    </div>

    <hr>

    {{-- ✅ Type de compte + info comptable --}}
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-select name="type" label="Type de compte" id="type-compte" required>
                <option value="">-- Choisir --</option>
                <option value="epargne">Épargne</option>
                <option value="tontine">Tontine</option>
            </x-adminlte-select>
        </div>

        {{-- 🔄 Compte Comptable avec recherche AJAX --}}
        <div class="col-md-4">
            <div class="form-group">
                <label for="compte_comptable_id" class="fw-bold">Compte Comptable</label>
                <select name="compte_comptable_id" id="compte_comptable_id" class="form-control" required>
                    <option value="">-- Sélectionner --</option>
                </select>
            </div>
        </div>

        <div class="col-md-4">
            <x-adminlte-input name="numero_compte" label="Numéro de compte" id="numero-compte" readonly placeholder="Généré automatiquement" />
        </div>
    </div>

    {{-- 🌀 Section Tontine --}}
    <div id="section-tontine" style="display: none;">
        <hr>
        <h4 class="text-info font-weight-bold">🌀 Informations Tontine</h4>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-select name="zone_id" id="zone_id" label="🌍 Zone">
                    <option value="">-- Sélectionner une zone --</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}">{{ $zone->code_zone }} - {{ $zone->nom }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>

            <div class="col-md-4">
                <x-adminlte-select name="cycle_tontine_id" id="cycle_tontine_id" label="🔁 Cycle de la Tontine">
                    <option value="">-- Choisir un cycle --</option>
                    @foreach($cycles as $cycle)
                        <option value="{{ $cycle->id }}">{{ $cycle->nom }} ({{ $cycle->jours }} jours)</option>
                    @endforeach
                </x-adminlte-select>
            </div>

            <div class="col-md-4">
                <x-adminlte-input name="mise" label="💵 Mise quotidienne (F CFA)" type="number" id="mise" min="100" placeholder="Ex : 1000" />
            </div>
        </div>
    </div>

    {{-- 💰 Section Épargne --}}
    <div id="section-epargne" style="display: none;">
        <hr>
        <h4 class="text-success font-weight-bold">💰 Frais d’ouverture & Dépôt initial</h4>

        <div class="row mb-2">
            <div class="col-md-5">
                <x-adminlte-select name="frais_select" label="Frais à ajouter" id="frais-select">
                    <option value="">-- Choisir un frais --</option>
                    @foreach($frais as $f)
                        <option value="{{ $f->id }}" 
                                data-montant="{{ $f->montant }}" 
                                data-libelle="{{ $f->libelle }}">
                            {{ $f->libelle }} - {{ number_format($f->montant, 0, ',', ' ') }} F
                        </option>
                    @endforeach
                </x-adminlte-select>
            </div>

            <div class="col-md-3">
                <x-adminlte-input name="montant_temp" label="Montant (F)" id="montant-temp" type="number" />
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <x-adminlte-button class="btn-success" type="button" onclick="ajouterFrais()" label="Ajouter" />
            </div>
        </div>

        <table class="table table-sm table-bordered">
            <thead>
                <tr>
                    <th>Libellé</th>
                    <th>Montant</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-frais"></tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th id="total-frais">0 F</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <div class="row">
            <div class="col-md-4">
                <x-adminlte-input name="depot_initial" label="Dépôt initial (optionnel)" type="number" />
            </div>
        </div>
    </div>

    <hr>
    <x-adminlte-button class="btn-primary" type="submit" label="✅ Enregistrer le Compte" />
</form>
@stop


@section('css')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

<style>
/* Ajuste la hauteur et l'alignement de Select2 */
.select2-container--bootstrap4 .select2-selection--single {
    height: 38px !important;
    display: flex;
    align-items: center;
    padding: 4px 12px;
    font-size: 14px;
}
.select2-container--bootstrap4 .select2-selection__rendered {
    line-height: 28px !important;
    color: #495057;
}
.select2-container--bootstrap4 .select2-selection__arrow {
    height: 36px !important;
    top: 1px;
    right: 8px;
}
.form-group label {
    font-weight: 600;
}
</style>
@stop

@section('js')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
function ajouterFrais() {
    const select = document.getElementById('frais-select');
    const selected = select.options[select.selectedIndex];
    const libelle = selected.dataset.libelle;
    const montant = parseFloat(document.getElementById('montant-temp').value || selected.dataset.montant || 0);
    const fraisId = selected.value;

    // ✅ Validation simplifiée (on supprime compteId)
    if (!fraisId || !montant) {
        alert("Veuillez sélectionner un frais et indiquer un montant.");
        return;
    }

    const table = document.getElementById('table-frais');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${libelle}<input type="hidden" name="frais_id[]" value="${fraisId}" /></td>
        <td>${montant.toLocaleString('fr-FR')} F<input type="hidden" name="frais_montant[]" value="${montant}" /></td>
        <td><button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove(); recalculerTotal();">❌</button></td>
    `;
    table.appendChild(row);
    recalculerTotal();
}

function recalculerTotal() {
    let total = 0;
    document.querySelectorAll('[name="frais_montant[]"]').forEach(input => {
        total += parseFloat(input.value);
    });
    document.getElementById('total-frais').textContent = total.toLocaleString('fr-FR') + ' F';
}

document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('type-compte');
    const epargneSection = document.getElementById('section-epargne');
    const tontineSection = document.getElementById('section-tontine');

    const toggleSections = () => {
        const type = typeSelect.value;
        epargneSection.style.display = type === 'epargne' ? 'block' : 'none';
        tontineSection.style.display = type === 'tontine' ? 'block' : 'none';

        // Champs requis dynamiques
        document.getElementById('zone_id').required = type === 'tontine';
        document.getElementById('cycle_tontine_id').required = type === 'tontine';
        document.getElementById('mise').required = type === 'tontine';
    };

    toggleSections();
    typeSelect.addEventListener('change', toggleSections);
});

// Compte comptable AJAX avec recherche
$('#compte_comptable_id').select2({
    theme: 'bootstrap4',
    width: '100%',
    placeholder: "-- Sélectionner --",
    allowClear: true,
    minimumInputLength: 0,
    ajax: {
        url: '{{ route("api.comptes-comptables") }}',
        dataType: 'json',
        delay: 250,
        data: function(params) { return { q: params.term || '' }; },
        processResults: function(data) { return { results: data }; }
    },
    templateSelection: function (data) {
        return data.text || "-- Sélectionner --";
    },
    templateResult: function (data) {
        return data.text;
    }
});
</script>
@endsection
