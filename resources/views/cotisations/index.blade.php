@extends('adminlte::page')

@section('title', 'Cotisations')

@section('content_header')
    <h1 class="text-center text-primary">💸 Cotisations Journalières par Zone</h1>
@stop

@section('content')

{{-- 🔘 Sélection de la zone + solde --}}
<div class="card shadow mb-3">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-6">
                <x-adminlte-select name="zone_id" label="🌍 Sélectionner une zone" id="zone_id">
                    <option value="">-- Choisir une zone --</option>
                    @foreach ($zones as $zone)
                        <option value="{{ $zone->id }}">{{ $zone->code_zone }} - {{ $zone->nom }}</option>
                    @endforeach
                </x-adminlte-select>
            </div>
            <div class="col-md-6">
                <div id="solde-zone" class="alert alert-info mt-4 d-none">
                    💰 <strong>Solde zone :</strong> <span id="montant-solde">--</span> FCFA
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 🔍 Recherche & Ajout cotisation --}}
<div class="card shadow mb-4">
    <div class="card-header bg-gradient-primary text-white">
        <h4 class="mb-0">➕ Ajouter une Cotisation</h4>
    </div>
    <div class="card-body">
        <form id="form-add-cotisation">
            @csrf
            <input type="hidden" id="souscription_id">
            <div class="row">
                <div class="col-md-6">
                    <label>🔎 Numéro de compte</label>
                    <input type="text" id="numero_compte" class="form-control" placeholder="Ex: Z02072500001" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-info w-100" id="btn-rechercher">🔍 Rechercher</button>
                </div>
            </div>

            <div class="row mt-3">
                <div class="col-md-4">
                    <label>Membre</label>
                    <input type="text" id="membre" class="form-control" disabled>
                </div>
                <div class="col-md-2">
                    <label>Mise</label>
                    <input type="text" id="mise" class="form-control" disabled>
                </div>
                <div class="col-md-2">
                    <label>Montant</label>
                    <input type="number" id="montant" class="form-control" min="100">
                </div>
                <div class="col-md-2">
                    <label>Position</label>
                    <input type="text" id="position" class="form-control" readonly>
                    <input type="hidden" id="position_hidden" name="position">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">➕ Ajouter</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 🧾 Panier --}}
<div class="card shadow">
    <div class="card-header bg-gradient-dark text-white">
        <h4 class="mb-0">🧾 Panier des Cotisations</h4>
    </div>
    <div class="card-body">
        <form id="form-panier" action="{{ route('cotisations.panier.valider') }}" method="POST">
            @csrf
            <input type="hidden" name="zone_id" id="zone_id_hidden">
            <input type="hidden" name="ouvrir_cycle" id="ouvrir_cycle" value="non">
            <input type="hidden" name="nouvelle_mise" id="nouvelle_mise_hidden" value="">

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="table-panier">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Membre</th>
                            <th>Numéro</th>
                            <th>Mise</th>
                            <th style="min-width:200px">Progression</th>
                            <th>Montant</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
            <div class="row mt-3 align-items-center">
                <div class="col-md-6">
                    <button type="button" class="btn btn-primary" id="btn-valider" disabled>
                        ✅ Valider les cotisations
                    </button>
                </div>
                <div class="col-md-6 text-end">
                    <h5 class="mb-0">
                        💰 <strong>Total cotisé :</strong> <span id="total-montant" class="text-success fw-bold">0</span> FCFA
                    </h5>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- 🌀 Modale ouverture de cycle --}}
<div class="modal fade" id="modalOuvrirCycle" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">⚠️ Cycle complet</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        Le cycle actuel est plein (31/31). Souhaitez-vous en ouvrir un nouveau ?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Non</button>
        <button type="button" class="btn btn-primary" id="btnOuvrirCycleOui">Oui, ouvrir</button>
      </div>
    </div>
  </div>
</div>


@stop

@section('js')
<script>
        let panier = [], zoneId = null, soldeZone = 0, compteActuel = null;

        // Raccourcis DOM
        const zoneSelect = document.getElementById('zone_id'),
            soldeDiv = document.getElementById('solde-zone'),
            montantSolde = document.getElementById('montant-solde'),
            zoneIdHidden = document.getElementById('zone_id_hidden'),
            btnRechercher = document.getElementById('btn-rechercher'),
            btnValider = document.getElementById('btn-valider'),
            formPanier = document.getElementById('form-panier');

        const numeroCompteInput = document.getElementById('numero_compte'),
            membreInput = document.getElementById('membre'),
            miseInput = document.getElementById('mise'),
            montantInput = document.getElementById('montant'),
            positionInput = document.getElementById('position'),
            positionHidden = document.getElementById('position_hidden');

        // ✅ Sélection d'une zone
        zoneSelect.addEventListener('change', () => {
            zoneId = zoneSelect.value;
            zoneIdHidden.value = zoneId;
            soldeDiv.classList.add('d-none');
            clearForm();
            if (!zoneId) return;

            fetch(`/api/zones/${zoneId}/solde`)
                .then(res => res.json())
                .then(data => {
                    soldeZone = parseFloat(data.solde || 0);
                    montantSolde.textContent = soldeZone.toLocaleString();
                    soldeDiv.classList.remove('d-none');
                })
                .catch(() => toastr.error("Erreur lors du chargement du solde de la zone."));
        });

        // 🔍 Recherche du compte
        btnRechercher.addEventListener('click', () => {
            compteActuel = null;
            const numero = numeroCompteInput.value.trim();
            if (!numero || !zoneId) return toastr.warning("Veuillez renseigner la zone et le numéro du compte.");

            fetch(`/api/compte-par-numero?type=tontine&numero=${encodeURIComponent(numero)}&zone_id=${zoneId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.error) {
                        clearForm();
                        return toastr.error("❌ Compte introuvable.");
                    }
                    compteActuel = data;
                    document.getElementById('souscription_id').value = data.souscription_id;
                    membreInput.value = `${data.membre.nom} ${data.membre.prenom}`;
                    miseInput.value = data.mise;
                    montantInput.value = data.mise;
                    positionInput.value = data.position;
                    positionHidden.value = data.position;
                })
                .catch(() => toastr.error("Erreur lors de la recherche du compte."));
        });

        // ➕ Ajouter une cotisation au panier
        document.getElementById('form-add-cotisation').addEventListener('submit', e => {
            e.preventDefault();
            if (!compteActuel) return toastr.warning("🔍 Recherchez un compte valide d’abord.");
            const montant = parseFloat(montantInput.value);
            if (isNaN(montant) || montant <= 0) return toastr.warning("Montant invalide.");
            if (montant > soldeZone) return toastr.error("💸 Solde zone insuffisant.");

            const mise = parseFloat(compteActuel.mise);
            const positionsAjoutees = Math.floor(montant / mise);
            const nouvellePosition = parseInt(compteActuel.position) + positionsAjoutees;

            // ⚠️ Cycle plein
            if (nouvellePosition > 31) {
                $('#modalOuvrirCycle').modal('show');
                return;
            }

            if (panier.some(p => p.souscription_id === compteActuel.souscription_id))
                return toastr.warning("⚠️ Ce compte est déjà dans le panier.");

            panier.push({
                compte_id: compteActuel.id,
                souscription_id: compteActuel.souscription_id,
                nom: `${compteActuel.membre.nom} ${compteActuel.membre.prenom}`,
                numero: compteActuel.numero_compte,
                mise: compteActuel.mise,
                montant: montant,
                position: nouvellePosition
            });

            soldeZone -= montant;
            montantSolde.textContent = soldeZone.toLocaleString();
            renderPanier();
            clearForm();
        });

        // 🧮 Rendu du panier
        function renderPanier() {
            const tbody = document.querySelector('#table-panier tbody'),
                totalSpan = document.getElementById('total-montant');
            tbody.innerHTML = '';
            let total = 0;

            panier.forEach((p, i) => {
                total += parseFloat(p.montant);
                const progressPercent = Math.min(Math.round((p.position / 31) * 100), 100);
                const reste = Math.max(0, 31 - p.position);
                let barClass = progressPercent >= 100 ? 'bg-success' :
                            progressPercent >= 70 ? 'bg-warning' : 'bg-danger';

                tbody.innerHTML += `
                    <tr>
                        <td>${i + 1}</td>
                        <td>${p.nom}<input type="hidden" name="cotisations[${i}][souscription_id]" value="${p.souscription_id}"></td>
                        <td>${p.numero}</td>
                        <td>${p.mise}</td>
                        <td>
                            <div class="progress" style="height:22px;">
                                <div class="progress-bar ${barClass}" style="width:${progressPercent}%">${p.position}/31</div>
                            </div>
                            <small>${reste} reste</small>
                        </td>
                        <td><input type="number" class="form-control" name="cotisations[${i}][montant]" value="${p.montant}" readonly></td>
                        <td><button type="button" class="btn btn-danger btn-sm" onclick="removePanier(${i})">🗑</button></td>
                    </tr>`;
            });

            totalSpan.textContent = total.toLocaleString();
            btnValider.disabled = panier.length === 0;
        }

        // 🔁 Supprimer un élément du panier
        function removePanier(index) {
            soldeZone += panier[index].montant;
            montantSolde.textContent = soldeZone.toLocaleString();
            panier.splice(index, 1);
            renderPanier();
        }

        // 🧹 Réinitialiser le formulaire
        function clearForm() {
            membreInput.value = miseInput.value = montantInput.value = positionInput.value = positionHidden.value = '';
            compteActuel = null;
        }

        // ✅ Validation du panier
        btnValider.addEventListener('click', e => {
            e.preventDefault();
            if (!panier.length) return;
            if (panier.some(p => p.position > 31)) {
                $('#modalOuvrirCycle').modal('show');
            } else {
                formPanier.submit();
            }
        });

        // 🌀 Ouverture du cycle sans rechargement
        document.addEventListener('DOMContentLoaded', function() {
            const btnOuvrirCycleOui = document.querySelector('#btnOuvrirCycleOui');
            if (!btnOuvrirCycleOui) return;

            btnOuvrirCycleOui.addEventListener('click', function() {
                const zoneId = document.querySelector('#zone_id').value;
                const souscriptionId = document.querySelector('#souscription_id').value;

                if (!zoneId || !souscriptionId)
                    return toastr.warning("Veuillez sélectionner une zone et un compte.");

                $('#modalOuvrirCycle').modal('hide');
                toastr.info("⏳ Ouverture du nouveau cycle en cours...");

                fetch(`/api/zones/${zoneId}/ouvrir-cycle`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ souscription_id: souscriptionId })
                })
                .then(res => res.json())
                .then(data => {
                    if (!data.success) throw new Error(data.message || 'Échec ouverture cycle.');

                    toastr.success("✅ Nouveau cycle ouvert avec succès !");
                    
                    // 🆕 Attacher le nouveau cycle au compte
                    if (compteActuel) {
                        compteActuel.cycle_tontine_id = data.nouveau_cycle.id;
                        compteActuel.position = 0;
                        positionInput.value = 0;
                        positionHidden.value = 0;
                    }

                    clearForm();
                    panier = [];
                    renderPanier();
                    toastr.info("Vous pouvez maintenant enregistrer de nouvelles cotisations.");
                })
                .catch(err => {
                    console.error('❌ Erreur ouverture cycle:', err);
                    toastr.error(err.message || 'Erreur serveur lors de l’ouverture du cycle.');
                });
            });
        });

    
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
@stop



