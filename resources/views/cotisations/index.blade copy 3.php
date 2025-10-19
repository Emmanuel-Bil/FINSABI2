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

{{-- 🔍 Rechercher Compte --}}
<div class="card shadow mb-4">
    <div class="card-header bg-gradient-primary text-white">
        <h4 class="mb-0">➕ Ajouter une Cotisation</h4>
    </div>
    <div class="card-body">
        <form id="form-add-cotisation">
            @csrf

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
                    <!-- Visible -->
                    <input type="text" id="position" class="form-control" readonly>
                    <!-- Caché (soumis) -->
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
        <form id="form-panier" action="{{ route('cotisations.validerPanier') }}" method="POST">
            @csrf

            {{-- ✅ champ caché zone_id --}}
            <input type="hidden" name="zone_id" id="zone_id_hidden" value="">

            {{-- ✅ champ caché qui sera rempli par la modale --}}
            <input type="hidden" name="ouvrir_cycle" id="ouvrir_cycle" value="non">

            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="table-panier">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Membre</th>
                            <th>Numéro</th>
                            <th>Mise</th>
                            <th style="min-width:200px">Progression</th> {{-- nouvelle colonne visuelle --}}
                            <th>Montant</th>
                            <th>Retirer</th>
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

{{-- Modal pour nouveau cycle avec modification mise --}}
<div class="modal fade" id="cycleModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-2xl shadow-lg">
            
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">⚙️ Nouveau Cycle</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                <!-- Étape 1 : Ouvrir un nouveau cycle -->
                <div id="step-ouvrir-cycle">
                    <p class="text-lg">Voulez-vous ouvrir un nouveau cycle immédiatement ?</p>
                    <p class="text-muted">Sinon, il sera reporté au mois prochain.</p>
                </div>

                <!-- Étape 2 : Modifier la mise -->
                <div id="step-modifier-mise" class="d-none">
                    <p class="text-lg">Souhaitez-vous modifier la mise pour ce nouveau cycle ?</p>
                    
                    <div id="form-modifier-mise" class="mt-3">
                        <label for="nouvelle_mise">Nouvelle mise (FCFA)</label>
                        <input type="number" id="nouvelle_mise" class="form-control" min="1000" step="100" />
                    </div>
                </div>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" id="btnNon">❌ Non</button>
                <button type="button" class="btn btn-success d-none" id="btnConfirmerMise">✅ Confirmer</button>
                <button type="button" class="btn btn-primary" id="btnOui">✔️ Oui</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Reliquat (affiché si dernier jour du mois et il reste des cotisations) --}}
<div class="modal fade" id="reliquatModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-2xl shadow-lg">
            <div class="modal-header bg-warning">
                <h5 class="modal-title">⚠️ Reliquat à reporter</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Il reste <strong id="reliquat-count">0</strong> cotisations à reporter pour le mois suivant.</p>
                <p class="text-muted">Ces cotisations seront automatiquement planifiées pour le cycle du mois prochain.</p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" data-dismiss="modal">Compris</button>
            </div>
        </div>
    </div>
</div>

@stop


@section('js')
<script>
    let panier = []
    let zoneId = null
    let soldeZone = 0
    let compteActuel = null

    const zoneSelect = document.getElementById('zone_id')
    const soldeDiv = document.getElementById('solde-zone')
    const montantSolde = document.getElementById('montant-solde')
    const zoneIdHidden = document.getElementById('zone_id_hidden')

    const numeroCompteInput = document.getElementById('numero_compte')
    const btnRechercher = document.getElementById('btn-rechercher')
    const membreInput = document.getElementById('membre')
    const miseInput = document.getElementById('mise')
    const montantInput = document.getElementById('montant')
    const positionInput = document.getElementById('position')
    const positionHidden = document.getElementById('position_hidden')
    const btnValider = document.getElementById('btn-valider')
    const formPanier = document.getElementById('form-panier')

    // Util: dernier jour du mois (nombre)
    function lastDayOfMonth() {
        const d = new Date()
        return new Date(d.getFullYear(), d.getMonth() + 1, 0).getDate()
    }

    // ✅ Changer de zone
    zoneSelect.addEventListener('change', () => {
        zoneId = zoneSelect.value
        zoneIdHidden.value = zoneId // 👈 Injection dans le form

        soldeDiv.classList.add('d-none')
        compteActuel = null
        clearForm()

        if (!zoneId) return

        fetch(`/api/zones/${zoneId}/solde`)
            .then(res => res.json())
            .then(data => {
                soldeZone = parseFloat(data.solde || 0)
                montantSolde.textContent = soldeZone.toLocaleString()
                soldeDiv.classList.remove('d-none')
            })
    })

    // 🔍 Rechercher compte
    btnRechercher.addEventListener('click', () => {
        compteActuel = null
        const numero = numeroCompteInput.value.trim()
        if (!numero || !zoneId) return alert("Remplir la zone et le numéro du compte")

        fetch(`/api/compte-par-numero?type=tontine&numero=${encodeURIComponent(numero)}&zone_id=${zoneId}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) {
                    clearForm()
                    return alert("❌ Compte introuvable.")
                }

                compteActuel = data
                membreInput.value = `${data.membre.nom} ${data.membre.prenom}`
                miseInput.value = data.mise
                montantInput.value = data.mise

                // ✅ Position : visible + hidden
                positionInput.value = data.position
                positionHidden.value = data.position

                // ✅ Mise à jour de la barre de progression au chargement
                updateProgressBar(data.position)
            })
            .catch(() => alert("Erreur lors de la recherche du compte."))
    })

    // ➕ Ajouter au panier
    document.getElementById('form-add-cotisation').addEventListener('submit', e => {
        e.preventDefault()

        if (!compteActuel) return alert("🔍 Veuillez rechercher un compte valide.")

        const montant = parseFloat(montantInput.value)
        if (isNaN(montant) || montant <= 0) return alert("Montant invalide.")
        if (montant > soldeZone) return alert("💸 Solde zone insuffisant.")

        const mise = parseFloat(compteActuel.mise)
        const positionsAjoutees = Math.floor(montant / mise)

        const dejaAjoute = panier.some(p => p.souscription_id === compteActuel.souscription_id)
        if (dejaAjoute) return alert("⚠️ Ce compte a déjà été ajouté au panier.")

        panier.push({
            compte_id: compteActuel.id,
            souscription_id: compteActuel.souscription_id,
            nom: `${compteActuel.membre.nom} ${compteActuel.membre.prenom}`,
            numero: compteActuel.numero_compte,
            mise: compteActuel.mise,
            montant: montant,
            position: parseInt(compteActuel.position) + positionsAjoutees
        })

        soldeZone -= montant
        montantSolde.textContent = soldeZone.toLocaleString()
        renderPanier()
        clearForm()
    })

    function renderPanier() {
        const tbody = document.querySelector('#table-panier tbody')
        const totalSpan = document.getElementById('total-montant')
        tbody.innerHTML = ''
        let total = 0

        const today = new Date()
        const isLastDay = today.getDate() >= lastDayOfMonth()

        panier.forEach((p, i) => {
            total += parseFloat(p.montant)
            const position = parseInt(p.position) || 0
            const progressPercent = Math.min(100, Math.round((position / 31) * 100))
            const reste = Math.max(0, 31 - position)

            // couleur selon progression
            let barClass = 'bg-danger' // rouge par défaut
            if (progressPercent >= 70 && progressPercent < 100) barClass = 'bg-warning'
            if (progressPercent >= 100) barClass = 'bg-success'

            // bouton reliquat (visible si dernier jour du mois ET reste > 0)
            let reliquatBtn = ''
            if (isLastDay && reste > 0) {
                reliquatBtn = `<button type="button" class="btn btn-sm btn-warning" onclick="showReliquat(${reste})">⚠️ Reliquat</button>`
            }

            tbody.innerHTML += `
                <tr>
                    <td>${i + 1}</td>
                    <td><input type="hidden" name="cotisations[${i}][souscription_id]" value="${p.souscription_id}">${p.nom}</td>
                    <td>${p.numero}</td>
                    <td>${p.mise}</td>
                    <td style="min-width:220px">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <div class="progress" style="height:22px;">
                                    <div class="progress-bar ${barClass}" role="progressbar" style="width: ${progressPercent}%">
                                        ${position}/31
                                    </div>
                                </div>
                            </div>
                            <small class="text-muted">${reste} reste</small>
                        </div>
                    </td>
                    <td><input type="number" class="form-control" name="cotisations[${i}][montant]" value="${p.montant}" required></td>
                    <td>
                        ${reliquatBtn}
                        <button type="button" class="btn btn-danger btn-sm mt-1" onclick="removePanier(${i})">🗑</button>
                    </td>
                </tr>
            `
        })

        totalSpan.textContent = total.toLocaleString()
        btnValider.disabled = panier.length === 0
    }

    function showReliquat(reste) {
        document.getElementById('reliquat-count').textContent = reste
        $('#reliquatModal').modal('show')
    }

    function removePanier(index) {
        soldeZone += panier[index].montant
        montantSolde.textContent = soldeZone.toLocaleString()
        panier.splice(index, 1)
        renderPanier()
    }

    function clearForm() {
        membreInput.value = ''
        miseInput.value = ''
        montantInput.value = ''
        positionInput.value = ''
        positionHidden.value = ''
        compteActuel = null
    }

    // ✅ Gestion validation avec modale cycle
    document.addEventListener('DOMContentLoaded', function () {
        const formPanier = document.getElementById('form-panier'); 
        const inputOuvrirCycle = document.getElementById('ouvrir_cycle'); 
        const btnValider = document.getElementById('btn-valider'); 

        let modifierMise = 'non';

        btnValider.addEventListener('click', function (e) {
            e.preventDefault();

            if (!panier || panier.length === 0) {
                console.warn("⚠️ Panier vide, rien à soumettre.");
                return;
            }

            let cycleTermine = panier.some(p => parseInt(p.position) >= 31);

            if (cycleTermine && (new Date().getDate() < 22)) {
                console.log("👉 Cycle terminé détecté, ouverture modale.");
                $('#cycleModal').modal('show');
            } else {
                console.log("✅ Cycle non terminé → envoi direct du formulaire.");
                logFormData(formPanier);
                formPanier.submit();
            }
        });

        document.getElementById('btnOui').addEventListener('click', function () {
            inputOuvrirCycle.value = 'oui';
            document.getElementById('step-ouvrir-cycle').classList.add('d-none');
            document.getElementById('step-modifier-mise').classList.remove('d-none');
            this.classList.add('d-none');
            document.getElementById('btnConfirmerMise').classList.remove('d-none');
        });

        document.getElementById('btnConfirmerMise').addEventListener('click', function () {
            const nouvelleMise = document.getElementById('nouvelle_mise').value;
            if (nouvelleMise && parseFloat(nouvelleMise) > 0) {
                modifierMise = 'oui';
                $('<input>').attr({
                    type: 'hidden',
                    name: 'nouvelle_mise',
                    value: nouvelleMise
                }).appendTo(formPanier);
            }
            $('<input>').attr({
                type: 'hidden',
                name: 'modifier_mise',
                value: modifierMise
            }).appendTo(formPanier);
            $('#cycleModal').modal('hide');
            logFormData(formPanier);
            formPanier.submit();
        });

        document.getElementById('btnNon').addEventListener('click', function () {
            inputOuvrirCycle.value = 'non';
            $('#cycleModal').modal('hide');
            logFormData(formPanier);
            formPanier.submit();
        });

        function logFormData(form) {
            const data = new FormData(form);
            console.group("📤 Champs envoyés au backend");
            for (let [key, value] of data.entries()) {
                console.log(key, "=", value);
            }
            console.groupEnd();
        }
    });

    // 🔥 Fonction pour mise à jour de la barre selon position
    function updateProgressBar(position) {
        let percent = Math.min((position / 31) * 100, 100);
        let bar = document.querySelector('#progress-bar');
        if (!bar) return;

        bar.style.width = percent + "%";
        bar.innerHTML = percent.toFixed(0) + "%";

        let barClass = 'bg-danger'; // rouge par défaut
        if (percent >= 70 && percent < 100) barClass = 'bg-warning'; // jaune
        if (percent >= 100) barClass = 'bg-success'; // vert

        bar.className = "progress-bar " + barClass;
    }
</script>


@stop
