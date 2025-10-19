@extends('adminlte::page')

@section('title', 'Ouverture de Compte')

@section('content_header')
    <h1>📘 Ouverture de Compte pour {{ $membre->nom }} {{ $membre->prenom }}</h1>
@stop

@section('content')
<form method="POST" action="{{ route('ouverture.compte.store') }}">
    @csrf

    <input type="hidden" name="membre_id" value="{{ $membre->id }}">

    {{-- ✅ Info Membre --}}
    <div class="row">
        <div class="col-md-6">
            <x-adminlte-input name="nom" label="Nom" value="{{ $membre->nom }}" readonly />
        </div>
        <div class="col-md-6">
            <x-adminlte-input name="prenom" label="Prénom" value="{{ $membre->prenom }}" readonly />
        </div>
    </div>

    <hr>

    {{-- ✅ Sélection type compte + numéro --}}
    <div class="row">
        <div class="col-md-4">
            <x-adminlte-select name="type" label="Type de compte" id="type-compte" required>
                <option value="">-- Choisir --</option>
                <option value="epargne">Épargne</option>
                <option value="tontine">Tontine</option>
            </x-adminlte-select>
        </div>
        <div class="col-md-4">
            <x-adminlte-select name="compte_comptable_id" label="Compte Comptable" id="select-comptable" required>
                @foreach($comptes_comptables as $compte)
                    <option value="{{ $compte->id }}">
                        {{ $compte->numero ?? 'NC' }} - {{ $compte->libelle ?? 'Sans nom' }}
                    </option>
                @endforeach
            </x-adminlte-select>
        </div>
        <div class="col-md-4">
            <x-adminlte-input name="numero_compte" label="Numéro de compte" id="numero-compte" readonly placeholder="Généré automatiquement" />
        </div>
    </div>

    {{-- ✅ Section Tontine --}}
    <div id="section-tontine" style="display: none;">
        <hr>
        <h4 class="text-info">🌀 Détails de la Tontine</h4>
        <div class="row">
            <div class="col-md-4">
                <x-adminlte-select name="zone_id" id="zone_id" label="🌍 Zone" required>
                    <option value="">-- Sélectionner une zone --</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}">{{ $zone->code_zone }} - {{ $zone->nom }}</option>
                    @endforeach
                </x-adminlte-select>
                @error('zone_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-4">
                {{-- Cycle --}}
                <x-adminlte-select name="cycle_tontine_id" id="cycle_tontine_id" label="🔁 Cycle de la Tontine" required>
                    <option value="">-- Choisir un cycle --</option>
                    @foreach($cycles as $cycle)
                        <option value="{{ $cycle->id }}">{{ $cycle->nom }} ({{ $cycle->jours }} jours)</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="mise" label="💵 Mise quotidienne (en F CFA)" type="number" id="mise" min="100" placeholder="Ex: 1000" />
            </div>
        </div>
    </div>

    {{-- ✅ Section Épargne --}}
    <div id="section-epargne" style="display: none;">
        <hr>
        <h4 class="text-success">💵 Frais d’Ouverture + Dépôt initial</h4>

        <div class="row mb-2">
            <div class="col-md-4">
                <x-adminlte-select name="frais_select" label="Choisir un frais" id="frais-select">
                    <option value="">-- Choisir --</option>
                    @foreach($frais as $f)
                        <option value="{{ $f->id }}" data-montant="{{ $f->montant }}" data-libelle="{{ $f->libelle }}" data-compte="{{ $f->compte_comptable_id }}">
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
                    <th>Compte Comptable</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="table-frais"></tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th id="total-frais">0 F</th>
                    <th colspan="2"></th>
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

@section('js')
<script>
function ajouterFrais() {
    const select = document.getElementById('frais-select');
    const selected = select.options[select.selectedIndex];
    const libelle = selected.dataset.libelle;
    const montant = parseFloat(document.getElementById('montant-temp').value || selected.dataset.montant || 0);
    const compteId = selected.dataset.compte;
    const fraisId = selected.value;

    if (!fraisId || !montant || !compteId) {
        alert("Veuillez remplir tous les champs du frais.");
        return;
    }

    const table = document.getElementById('table-frais');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td>${libelle}<input type="hidden" name="frais_id[]" value="${fraisId}" /></td>
        <td>${montant.toLocaleString('fr-FR')} F<input type="hidden" name="frais_montant[]" value="${montant}" /></td>
        <td>${compteId}</td>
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
        const isEpargne = typeSelect.value === 'epargne';
        const isTontine = typeSelect.value === 'tontine';

        epargneSection.style.display = isEpargne ? 'block' : 'none';
        tontineSection.style.display = isTontine ? 'block' : 'none';

        document.getElementById('zone_id').required = isTontine;
        document.getElementById('cycle_tontine_id').required = isTontine;
        document.getElementById('mise').required = isTontine;
    };

    typeSelect.addEventListener('change', toggleSections);
    toggleSections(); // Initial call
});
</script>
@endsection
