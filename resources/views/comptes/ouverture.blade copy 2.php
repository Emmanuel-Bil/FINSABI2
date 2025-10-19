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
                <x-adminlte-select name="zone_id" label="Zone">
                    <option value="">-- Sélectionner --</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->id }}" data-code="{{ $zone->code_zone }}">{{ $zone->nom }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-select name="cycle_tontine_id" label="Cycle">
                    <option value="">-- Sélectionner --</option>
                    @foreach($cycles as $cycle)
                        <option value="{{ $cycle->id }}">{{ $cycle->nom }} ({{ $cycle->jours }} jours)</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-4">
                <x-adminlte-input name="mise" label="Mise par jour (F)" type="number" />
            </div>
        </div>
    </div>

    {{-- ✅ Section Épargne (frais + dépôt) --}}
    <div id="section-epargne" style="display: none;">
        <hr>
        <h4 class="text-success">💵 Frais d’Ouverture + Dépôt initial</h4>

        {{-- Sélection de frais --}}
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

        {{-- Tableau panier --}}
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

        {{-- Dépôt initial --}}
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
    let totalFrais = 0;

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
            <td>
                ${libelle}
                <input type="hidden" name="frais_id[]" value="${fraisId}" />
            </td>
            <td>
                ${montant.toLocaleString('fr-FR')} F
                <input type="hidden" name="frais_montant[]" value="${montant}" />
            </td>
            <td>
                ${compteId}
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm" onclick="this.closest('tr').remove(); recalculerTotal();">❌</button>
            </td>
        `;
        table.appendChild(row);
        recalculerTotal();
    }

    function recalculerTotal() {
        totalFrais = 0;
        document.querySelectorAll('[name="frais_montant[]"]').forEach(input => {
            totalFrais += parseFloat(input.value);
        });
        document.getElementById('total-frais').textContent = totalFrais.toLocaleString('fr-FR') + ' F';
    }

    document.addEventListener('DOMContentLoaded', () => {
        const typeSelect = document.getElementById('type-compte');
        const epargneSection = document.getElementById('section-epargne');
        const tontineSection = document.getElementById('section-tontine');
        const numeroInput = document.getElementById('numero-compte');
        const comptableSelect = document.getElementById('select-comptable');
        const fraisSelect = document.getElementById('frais-select');
        const montantInput = document.getElementById('montant-temp');

        typeSelect.addEventListener('change', () => {
            epargneSection.style.display = typeSelect.value === 'epargne' ? 'block' : 'none';
            tontineSection.style.display = typeSelect.value === 'tontine' ? 'block' : 'none';
        });

        fraisSelect.addEventListener('change', () => {
            const selected = fraisSelect.options[fraisSelect.selectedIndex];
            montantInput.value = selected.dataset.montant || '';
        });

        comptableSelect.addEventListener('change', () => {
            const selected = comptableSelect.options[comptableSelect.selectedIndex];
            if (!selected) return;
            const code = selected.text.split(' - ')[0];
            const now = new Date();
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const yy = String(now.getFullYear()).slice(-2);
            numeroInput.value = code + mm + yy + 'XXXXX';
        });
    });
</script>
<script>
function updateNumeroCompteTontine() {
    const zoneId = document.getElementById('zone_id').value;
    const compteId = document.getElementById('compte_comptable_id').value;

    console.log("ZONE:", zoneId, "COMPTE:", compteId); // 🪵 log

    if (zoneId && compteId) {
        fetch(`/api/generer-numero-compte-tontine?zone_id=${zoneId}&compte_comptable_id=${compteId}`)
            .then(res => res.json())
            .then(data => {
                console.log("NUMÉRO REÇU :", data);
                document.getElementById('numero_compte_preview').value = data.numero_compte || '';
            })
            .catch(err => console.error("Erreur fetch:", err));
    }
}

document.getElementById('zone_id')?.addEventListener('change', updateNumeroCompteTontine);
document.getElementById('compte_comptable_id')?.addEventListener('change', updateNumeroCompteTontine);
</script>



@endsection
