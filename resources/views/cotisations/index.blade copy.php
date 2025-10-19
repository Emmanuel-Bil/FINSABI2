@extends('adminlte::page')

@section('title', 'Cotisations Tontine')

@section('content_header')
    <h1 class="text-primary font-weight-bold">💰 Cotisations Tontine</h1>
@stop

@section('content')
<div class="container-fluid">
    <!-- Sélection zone -->
    <div class="card card-primary">
        <div class="card-header">
            <h3 class="card-title">Sélectionner la zone</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <label for="zone_id">Zone</label>
                    <select name="zone_id" id="zone_id" class="form-control" required>
                        <option value="">-- Choisir une zone --</option>
                        @foreach ($zones as $zone)
                            <option value="{{ $zone->id }}">{{ $zone->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label>Solde actuel de la zone</label>
                    <input type="text" id="solde_zone" class="form-control text-right font-weight-bold" readonly value="0 FCFA">
                </div>
            </div>
        </div>
    </div>

    <!-- Recherche compte -->
    <div class="card card-info mt-3">
        <div class="card-header">
            <h3 class="card-title">Recherche de compte</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label for="numero_compte">Numéro de Compte</label>
                    <input type="text" id="numero_compte" class="form-control" placeholder="Ex: 4010925" />
                </div>
                <div class="col-md-2">
                    <button type="button" id="btn-rechercher" class="btn btn-primary mt-4">🔍 Rechercher</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Infos membre -->
    <div class="card card-success mt-3">
        <div class="card-header">
            <h3 class="card-title">Infos Membre</h3>
        </div>
        <div class="card-body">
            <form id="form-add-cotisation">
                <input type="hidden" id="position_hidden" />
                <input type="hidden" id="souscription_id" />

                <div class="row">
                    <div class="col-md-4">
                        <label>Membre</label>
                        <input type="text" id="membre" class="form-control" readonly>
                    </div>
                    <div class="col-md-2">
                        <label>Mise</label>
                        <input type="text" id="mise" class="form-control" readonly>
                    </div>
                    <div class="col-md-2">
                        <label>Montant à cotiser</label>
                        <input type="number" id="montant" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label>Position</label>
                        <input type="text" id="position" class="form-control" readonly>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success mt-4">➕ Ajouter</button>
                    </div>
                </div>
            </form>

            <!-- Progression -->
            <div class="mt-3">
                <label>Progression du cycle</label>
                <div class="progress">
                    <div id="progress-bar" class="progress-bar bg-danger" style="width:0%">0%</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Panier -->
    <div class="card card-warning mt-3">
        <div class="card-header">
            <h3 class="card-title">🛒 Panier de Cotisations</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered" id="table-panier">
                <thead>
                    <tr>
                        <th>Membre</th>
                        <th>Montant</th>
                        <th>Position</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="tbody-panier"></tbody>
            </table>
            <div class="mt-2 text-right">
                <strong>Total : <span id="total-panier">0</span> FCFA</strong>
            </div>
            <button id="btn-valider" class="btn btn-primary mt-3">💾 Valider Cotisations</button>
        </div>
    </div>
</div>

<!-- Modal Cycle Terminé -->
<div class="modal fade" id="modal-cycle" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title">Cycle terminé ⚠️</h5>
      </div>
      <div class="modal-body">
        <p>Ce membre a atteint la fin du cycle (31/31 jours).</p>
        <p>Souhaitez-vous <strong>ouvrir un nouveau cycle</strong> ou <strong>reporter</strong> cette cotisation ?</p>
      </div>
      <div class="modal-footer">
        <button id="btn-ouvrir-cycle" class="btn btn-success">Ouvrir un nouveau cycle</button>
        <button id="btn-reporter" class="btn btn-secondary" data-dismiss="modal">Reporter</button>
      </div>
    </div>
  </div>
</div>
@stop

@section('js')
<script>
let zoneId = null;
let compteActuel = null;
let panier = [];

// ✅ Sélection de la zone
document.getElementById('zone_id').addEventListener('change', function () {
    zoneId = this.value;
    if (!zoneId) return;

    // Charger solde de la zone
    fetch(`/api/zone/${zoneId}/solde`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('solde_zone').value = `${data.solde ?? 0} FCFA`;
        });
});

// 🔍 Recherche du compte
document.getElementById('btn-rechercher').addEventListener('click', () => {
    const numero = document.getElementById('numero_compte').value.trim();
    if (!numero || !zoneId) return alert("⚠️ Sélectionner une zone et saisir un numéro.");

    fetch(`/api/compte-par-numero?type=tontine&numero=${encodeURIComponent(numero)}&zone_id=${zoneId}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                clearForm();
                return alert("❌ Compte introuvable.");
            }

            compteActuel = data;

            document.getElementById('souscription_id').value = data.souscription_id;
            document.getElementById('membre').value = `${data.membre.nom} ${data.membre.prenom}`;
            document.getElementById('mise').value = data.mise;
            document.getElementById('montant').value = data.mise;
            document.getElementById('position').value = data.position;
            document.getElementById('position_hidden').value = data.position;

            if (data.cycle_termine) {
                $('#modal-cycle').modal('show');
                document.getElementById('montant').disabled = true;
            } else {
                document.getElementById('montant').disabled = false;
            }

            updateProgressBar(data.position, data.cycle_termine);
        })
        .catch(() => alert("Erreur lors de la recherche."));
});

// ➕ Ajouter au panier
document.getElementById('form-add-cotisation').addEventListener('submit', e => {
    e.preventDefault();
    if (!compteActuel) return alert("Aucun compte sélectionné.");
    if (compteActuel.cycle_termine) {
        $('#modal-cycle').modal('show');
        return;
    }

    const montant = parseFloat(document.getElementById('montant').value);
    const position = parseInt(document.getElementById('position_hidden').value) + 1;

    panier.push({
        souscription_id: document.getElementById('souscription_id').value,
        membre: compteActuel.membre.nom + " " + compteActuel.membre.prenom,
        montant,
        position
    });

    renderPanier();
});

// 🗑 Supprimer du panier
function removeFromPanier(i) {
    panier.splice(i, 1);
    renderPanier();
}

// 💾 Valider cotisations
document.getElementById('btn-valider').addEventListener('click', () => {
    if (!panier.length) return alert("Le panier est vide.");

    fetch(`/api/cotisations/valider`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
        body: JSON.stringify({ cotisations: panier })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert("✅ Cotisations enregistrées avec succès !");
            panier = [];
            renderPanier();
            clearForm();
        } else {
            alert("⚠️ " + (data.message ?? "Erreur inconnue"));
        }
    })
    .catch(() => alert("Erreur réseau lors de la validation."));
});

// 🔄 Fonctions utilitaires
function renderPanier() {
    const tbody = document.getElementById('tbody-panier');
    tbody.innerHTML = "";
    let total = 0;

    panier.forEach((p, i) => {
        total += p.montant;
        tbody.innerHTML += `
            <tr>
                <td>${p.membre}</td>
                <td>${p.montant}</td>
                <td>${p.position}</td>
                <td><button class="btn btn-danger btn-sm" onclick="removeFromPanier(${i})">❌</button></td>
            </tr>
        `;
    });

    document.getElementById('total-panier').innerText = total;
}

function updateProgressBar(position, terminee = false) {
    let percent = Math.min((position / 31) * 100, 100);
    let bar = document.querySelector('#progress-bar');
    bar.style.width = percent + "%";
    bar.innerHTML = terminee ? "Cycle terminé ✅" : `${percent.toFixed(0)}%`;

    let barClass = 'bg-danger';
    if (percent >= 70 && percent < 100) barClass = 'bg-warning';
    if (terminee) barClass = 'bg-success';
    bar.className = "progress-bar " + barClass;
}

function clearForm() {
    document.getElementById('membre').value = "";
    document.getElementById('mise').value = "";
    document.getElementById('montant').value = "";
    document.getElementById('position').value = "";
    document.getElementById('position_hidden').value = "";
    updateProgressBar(0);
}
</script>
@stop
