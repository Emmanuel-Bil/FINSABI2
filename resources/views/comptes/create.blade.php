@extends('adminlte::page')

@section('title', 'Ouverture de compte')
@section('content')

<div class="container mt-4">
    <h3 class="text-center text-primary mb-4">📅 Ouverture d’un Compte Client</h3>

    <form id="form-compte">
        @csrf

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">👤 Informations sur le Membre</div>
            <div class="card-body">
                <select name="membre_id" class="form-control mb-2">
                    <option value="">-- Choisir un membre --</option>
                    @foreach ($membres as $membre)
                        <option value="{{ $membre->id }}">{{ $membre->nom }} {{ $membre->prenom }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-info text-white">🏦 Paramètres du Compte</div>
            <div class="card-body">
                <select name="type" id="type" class="form-control mb-2">
                    <option value="">-- Sélectionner --</option>
                    <option value="epargne">Épargne</option>
                    <option value="tontine">Tontine</option>
                </select>

                <select name="compte_comptable_id" class="form-control mb-2">
                    <option value="">-- Compte comptable --</option>
                    @foreach($comptes_comptables as $c)
                        <option value="{{ $c->id }}">{{ $c->numero }} - {{ $c->libelle }}</option>
                    @endforeach
                </select>

                <input type="text" class="form-control" id="numero_compte" name="numero_compte" readonly placeholder="Numéro auto-généré" />
            </div>
        </div>

        {{-- Frais à facturer --}}
        <div class="card mb-4">
            <div class="card-header bg-warning">💸 Frais</div>
            <div class="card-body">
                <div class="d-flex">
                    <select id="frais_id" class="form-control me-2">
                        <option value="">-- Choisir un frais --</option>
                        @foreach ($frais_disponibles as $frais)
                            <option value="{{ $frais->id }}" data-montant="{{ $frais->montant }}" data-libelle="{{ $frais->libelle }}">{{ $frais->libelle }} — {{ number_format($frais->montant, 0, ',', ' ') }} FCFA</option>
                        @endforeach
                    </select>
                    <button type="button" id="ajouter-frais" class="btn btn-primary">➕ Ajouter</button>
                </div>

                <table class="table table-bordered mt-3" id="table-panier">
                    <thead>
                        <tr><th>Libellé</th><th class="text-end">Montant</th><th>Action</th></tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot><tr><th>Total</th><th id="total-montant" class="text-end">0</th><th></th></tr></tfoot>
                </table>
            </div>
        </div>

        <input type="hidden" name="panier" id="panier-json" />

        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg">📄 Créer le Compte & Générer la Facture</button>
        </div>
    </form>
</div>

@endsection

@section('js')
<script>
let panier = [];

$('#type').on('change', function () {
    let prefix = $(this).val().substring(0, 3).toUpperCase();
    let random = Math.random().toString(36).substring(2, 7).toUpperCase();
    let date = new Date().toISOString().slice(0,10).replace(/-/g, "");
    $('#numero_compte').val(`${prefix}-${date}-${random}`);
});

$('#ajouter-frais').on('click', function () {
    const selected = $('#frais_id option:selected');
    const id = selected.val();
    if (!id) return;

    const libelle = selected.data('libelle');
    const montant = selected.data('montant');

    panier.push({ id, libelle, montant });
    updatePanier();
});

function updatePanier() {
    let total = 0;
    const tbody = $('#table-panier tbody');
    tbody.html('');

    panier.forEach((item, index) => {
        total += parseFloat(item.montant);
        tbody.append(`
            <tr>
                <td>${item.libelle}</td>
                <td class="text-end">${parseInt(item.montant).toLocaleString()}</td>
                <td><button type="button" class="btn btn-sm btn-danger" onclick="supprimerFrais(${index})">❌</button></td>
            </tr>
        `);
    });

    $('#total-montant').text(total.toLocaleString());
    $('#panier-json').val(JSON.stringify(panier));
}

function supprimerFrais(index) {
    panier.splice(index, 1);
    updatePanier();
}

$('#form-compte').on('submit', function (e) {
    e.preventDefault();

    $.ajax({
        url: '{{ route('comptes.store') }}',
        method: 'POST',
        data: $(this).serialize(),
        success: function (res) {
            alert('✅ Compte créé !');
            window.location.href = res.redirect_url;
        },
        error: function (xhr) {
            alert('❌ Erreur : ' + xhr.responseJSON.message);
        }
    });
});
</script>
@endsection
