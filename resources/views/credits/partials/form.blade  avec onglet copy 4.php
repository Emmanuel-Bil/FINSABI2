<form action="{{ $action }}" method="POST" id="form-credit">
    @csrf
    @if($method === 'PUT')
        @method('PUT')
    @endif

    {{-- Messages d’erreur --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Wizard navigation --}}
    <ul class="nav nav-pills mb-3 justify-content-center" id="wizardTabs">
        <li class="nav-item">
            <button class="nav-link active" data-step="1" type="button">1. Membre</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-step="2" type="button">2. Cautions</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-step="3" type="button">3. Crédit</button>
        </li>
    </ul>

    {{-- Step 1 : Membre --}}
    <div class="wizard-step" data-step="1">
        <div class="card p-3">
            <h5 class="mb-3">Recherche Membre</h5>
            <div class="input-group mb-3">
                <input type="text" id="numero_compte" class="form-control" placeholder="N° Compte">
                <button type="button" class="btn btn-primary" id="btn-rechercher">Rechercher</button>
            </div>

            <input type="hidden" name="membre_id" id="membre_id">
            <input type="hidden" name="membre_moral_id" id="membre_moral_id">
            <input type="hidden" name="compte_id" id="compte_id">

            <h6>Infos Membre</h6>
            <table class="table table-sm table-bordered" id="table_info_membre">
                <tr><th>Nom</th><td id="membre_nom">-</td></tr>
                <tr><th>Prénom</th><td id="membre_prenom">-</td></tr>
                <tr><th>Date naissance</th><td id="membre_date_naissance">-</td></tr>
                <tr><th>Lieu naissance</th><td id="membre_lieu_naissance">-</td></tr>
                <tr><th>Adresse</th><td id="membre_adresse">-</td></tr>
                <tr><th>Contacts</th><td id="membre_contacts">-</td></tr>
                <tr><th>Pièce</th><td id="membre_type_piece">-</td></tr>
                <tr><th>N° Pièce</th><td id="membre_numero_piece">-</td></tr>
            </table>

            <h6>Infos Compte</h6>
            <table class="table table-sm table-bordered" id="table_info_compte">
                <tr><th>Type</th><td id="compte_type">-</td></tr>
                <tr><th>Numéro</th><td id="compte_numero">-</td></tr>
                <tr><th>Solde</th><td id="compte_solde">-</td></tr>
                <tr><th>Crédits</th><td id="compte_nombre_credits">-</td></tr>
            </table>
        </div>
    </div>

    {{-- Step 2 : Cautions --}}
    <div class="wizard-step d-none" data-step="2">
        <div class="card p-3">
            <h5>Cautions</h5>
            <div id="cautions-wrapper">
                <div class="caution-item border p-2 mb-2 rounded">
                    <div class="form-row">
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][nom]" placeholder="Nom" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][prenom]" placeholder="Prénom" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][numero_piece]" placeholder="N° pièce" class="form-control">
                        </div>
                    </div>
                    <div class="form-row mt-2">
                        <div class="col-md-8">
                            <input type="text" name="cautions[0][adresse]" placeholder="Adresse" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][contact]" placeholder="Contact" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-outline-success" id="add-caution">+ Ajouter une caution</button>
        </div>
    </div>

    {{-- Step 3 : Crédit --}}
    <div class="wizard-step d-none" data-step="3">
        <div class="card p-3">
            <h5>Crédit</h5>
            <div class="form-row mb-2">
                <div class="col-md-4">
                    <label>Montant</label>
                    <input type="number" name="montant_demande" id="montant_demande" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Durée (mois)</label>
                    <input type="number" name="duree" id="duree" class="form-control">
                </div>
                <div class="col-md-4">
                    <label>Taux (%)</label>
                    <input type="number" step="0.01" name="taux_interet" id="taux_interet" class="form-control">
                </div>
            </div>
            <div class="form-row mb-2">
                <div class="col-md-4">
                    <label>Type intérêt</label>
                    <select name="type_interet" id="type_interet" class="form-control">
                        <option value="lineaire">Linéaire</option>
                        <option value="annuite">Annuité</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label>Frais dossier</label>
                    <input type="text" name="frais_dossier" id="frais_dossier" class="form-control" readonly>
                </div>
                <div class="col-md-4">
                    <label>Épargne nantie</label>
                    <input type="text" name="epargne_nantie" id="epargne_nantie" class="form-control" readonly>
                </div>
            </div>
            <div class="form-row mb-3">
                <div class="col-md-4">
                    <label>Assurance</label>
                    <input type="text" name="assurance" id="assurance" class="form-control" readonly>
                </div>
            </div>

            <h6>Tableau d’amortissement</h6>
            <div id="tableau_amortissement"></div>
            <div id="resume_amortissement" class="mt-2"></div>
        </div>
    </div>

    {{-- Boutons navigation --}}
    <div class="d-flex justify-content-between mt-3">
        <button type="button" class="btn btn-secondary d-none" id="prevStep">
            <i class="fas fa-arrow-left"></i> Précédent
        </button>
        <button type="button" class="btn btn-primary" id="nextStep">
            Suivant <i class="fas fa-arrow-right"></i>
        </button>
        <button type="submit" class="btn btn-success d-none" id="submitBtn">
            <i class="fas fa-save"></i> Enregistrer
        </button>
    </div>
</form>

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function safe(val) {
        return (val !== null && val !== undefined && val !== '') ? val : '-';
    }

    // Wizard
    let currentStep = 1;
    const totalSteps = 3;

    function showStep(step) {
        document.querySelectorAll('.wizard-step').forEach(el => el.classList.add('d-none'));
        document.querySelector(`.wizard-step[data-step="${step}"]`).classList.remove('d-none');
        document.querySelectorAll('#wizardTabs .nav-link').forEach(el => el.classList.remove('active'));
        document.querySelector(`#wizardTabs .nav-link[data-step="${step}"]`).classList.add('active');

        document.getElementById('prevStep').classList.toggle('d-none', step === 1);
        document.getElementById('nextStep').classList.toggle('d-none', step === totalSteps);
        document.getElementById('submitBtn').classList.toggle('d-none', step !== totalSteps);
    }

    document.getElementById('nextStep').addEventListener('click', function () {
        if (currentStep < totalSteps) { currentStep++; showStep(currentStep); }
    });

    document.getElementById('prevStep').addEventListener('click', function () {
        if (currentStep > 1) { currentStep--; showStep(currentStep); }
    });

    document.querySelectorAll('#wizardTabs .nav-link').forEach(btn => {
        btn.addEventListener('click', function () {
            currentStep = parseInt(this.dataset.step);
            showStep(currentStep);
        });
    });

    showStep(currentStep);

    // Recherche membre
    document.getElementById('btn-rechercher').addEventListener('click', function() {
        let numero = document.getElementById('numero_compte').value.trim();
        if (!numero) return alert("Veuillez saisir un numéro de compte");

        fetch(`/api/membres/find-by-compte/${numero}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('compte_id').value = data.compte.id;

                    if (data.type === 'physique') {
                        document.getElementById('membre_id').value = data.membre.id;
                        document.getElementById('membre_moral_id').value = '';
                        document.getElementById('membre_nom').innerText = safe(data.membre.nom);
                        document.getElementById('membre_prenom').innerText = safe(data.membre.prenom);
                        document.getElementById('membre_date_naissance').innerText = safe(data.membre.date_naissance);
                        document.getElementById('membre_lieu_naissance').innerText = safe(data.membre.lieu_naissance);
                        document.getElementById('membre_adresse').innerText = safe(data.membre.quartier);
                        document.getElementById('membre_contacts').innerText = `${safe(data.membre.contact1)} / ${safe(data.membre.contact2)}`;
                        document.getElementById('membre_type_piece').innerText = safe(data.membre.type_piece);
                        document.getElementById('membre_numero_piece').innerText = safe(data.membre.numero_piece);
                    } else {
                        document.getElementById('membre_moral_id').value = data.membre.id;
                        document.getElementById('membre_id').value = '';
                        document.getElementById('membre_nom').innerText = safe(data.membre.raison_sociale);
                        document.getElementById('membre_adresse').innerText = safe(data.membre.siege_social);
                        document.getElementById('membre_contacts').innerText = `${safe(data.membre.contact1)} / ${safe(data.membre.contact2)}`;
                        document.getElementById('membre_type_piece').innerText = 'RCCM';
                        document.getElementById('membre_numero_piece').innerText = safe(data.membre.rccm);
                    }

                    document.getElementById('compte_type').innerText = safe(data.compte.type);
                    document.getElementById('compte_numero').innerText = safe(data.compte.numero_compte);
                    document.getElementById('compte_solde').innerText = safe(data.compte.solde);
                    document.getElementById('compte_nombre_credits').innerText = (data.compte.credit_en_cours ?? 0) + (data.compte.credit_solde ?? 0);

                } else {
                    document.querySelectorAll('#table_info_membre td, #table_info_compte td').forEach(td => td.innerText = '-');
                    document.getElementById('membre_id').value = '';
                    document.getElementById('membre_moral_id').value = '';
                    document.getElementById('compte_id').value = '';
                }
            });
    });

    // Calcul amortissement
    function calculerCredit() {
        let montant = parseFloat(document.getElementById('montant_demande').value) || 0;
        let duree = parseInt(document.getElementById('duree').value) || 0;
        let tauxAnnuel = parseFloat(document.getElementById('taux_interet').value) || 0;
        let type = document.getElementById('type_interet').value;

        let tauxMensuel = Math.pow(1 + tauxAnnuel/100, 1/12) - 1;

        document.getElementById('frais_dossier').value = (montant * 0.015).toFixed(2);
        document.getElementById('epargne_nantie').value = (montant * 0.3).toFixed(2);
        document.getElementById('assurance').value = (montant * 0.0007 * duree).toFixed(2);

        let html = '<table class="table table-sm table-bordered"><thead><tr><th>#</th><th>Capital</th><th>Intérêt</th><th>Échéance</th><th>Reste</th></tr></thead><tbody>';
        let reste = montant;
        let totalCapital = 0, totalInteret = 0, totalEcheance = 0;

        if (type === 'lineaire') {
            let capitalFixe = montant / duree;
            for (let i = 1; i <= duree; i++) {
                let interet = reste * tauxMensuel;
                let echeance = capitalFixe + interet;
                reste -= capitalFixe;

                totalCapital += capitalFixe;
                totalInteret += interet;
                totalEcheance += echeance;

                html += `<tr><td>${i}</td><td>${capitalFixe.toFixed(2)}</td><td>${interet.toFixed(2)}</td><td>${echeance.toFixed(2)}</td><td>${Math.max(reste,0).toFixed(2)}</td></tr>`;
            }
        } else {
            let annuite = montant * (tauxMensuel / (1 - Math.pow(1 + tauxMensuel, -duree)));
            for (let i = 1; i <= duree; i++) {
                let interet = reste * tauxMensuel;
                let capital = annuite - interet;
                reste -= capital;

                totalCapital += capital;
                totalInteret += interet;
                totalEcheance += annuite;

                html += `<tr><td>${i}</td><td>${capital.toFixed(2)}</td><td>${interet.toFixed(2)}</td><td>${annuite.toFixed(2)}</td><td>${Math.max(reste,0).toFixed(2)}</td></tr>`;
            }
        }

        html += `<tr class="table-secondary fw-bold">
                    <td>Total</td><td>${totalCapital.toFixed(2)}</td><td>${totalInteret.toFixed(2)}</td><td>${totalEcheance.toFixed(2)}</td><td>-</td>
                </tr></tbody></table>`;

        document.getElementById('tableau_amortissement').innerHTML = html;
        document.getElementById('resume_amortissement').innerHTML = `<div class="mt-2 fw-bold">
            Total intérêts payés : ${totalInteret.toFixed(2)} | Coût total du crédit : ${(totalCapital + totalInteret).toFixed(2)}
        </div>`;
    }

    ['montant_demande','duree','taux_interet','type_interet'].forEach(id => {
        document.getElementById(id).addEventListener('input', calculerCredit);
    });

    // Cautions dynamiques
    let cautionIndex = 1;
    document.getElementById("add-caution").addEventListener("click", function () {
        let wrapper = document.getElementById("cautions-wrapper");
        let cautionHtml = `
        <div class="caution-item border p-2 mb-2 rounded">
            <div class="form-row">
                <div class="col-md-4"><input type="text" name="cautions[${cautionIndex}][nom]" placeholder="Nom" class="form-control" required></div>
                <div class="col-md-4"><input type="text" name="cautions[${cautionIndex}][prenom]" placeholder="Prénom" class="form-control"></div>
                <div class="col-md-4"><input type="text" name="cautions[${cautionIndex}][numero_piece]" placeholder="N° pièce" class="form-control"></div>
            </div>
            <div class="form-row mt-2">
                <div class="col-md-8"><input type="text" name="cautions[${cautionIndex}][adresse]" placeholder="Adresse" class="form-control"></div>
                <div class="col-md-4"><input type="text" name="cautions[${cautionIndex}][contact]" placeholder="Contact" class="form-control"></div>
            </div>
            <button type="button" class="btn btn-danger btn-sm mt-2 remove-caution">❌ Supprimer</button>
        </div>`;
        wrapper.insertAdjacentHTML("beforeend", cautionHtml);


            cautionIndex++;
        });

        // suppression dynamique
        document.getElementById("cautions-wrapper").addEventListener("click", function (e) {
            if (e.target.classList.contains("remove-caution")) {
                e.target.closest(".caution-item").remove();
            }
        });
    });
</script>
@endsection
