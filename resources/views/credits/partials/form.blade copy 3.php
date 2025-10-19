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

    {{-- Recherche du membre --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-search"></i> Recherche du membre
        </div>
        <div class="card-body">
            <div class="row g-2">
                <div class="col-md-6">
                    <label class="form-label fw-bold">Numéro de compte</label>
                    <div class="input-group">
                        <input type="text" id="numero_compte" class="form-control" placeholder="Ex: 101072500009">
                        <button type="button" id="btn-rechercher" class="btn btn-primary">
                            <i class="fas fa-search"></i> Rechercher
                        </button>
                    </div>
                    {{-- Hidden fields --}}
                    <input type="hidden" name="membre_id" id="membre_id" value="{{ old('membre_id', $credit?->membre_id) }}">
                    <input type="hidden" name="membre_moral_id" id="membre_moral_id" value="{{ old('membre_moral_id', $credit?->membre_moral_id) }}">
                    <input type="hidden" name="compte_id" id="compte_id" value="{{ old('compte_id', $credit?->compte_id) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- Informations du membre --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-info text-white">
            <i class="fas fa-user"></i> Informations du membre
        </div>
        <div class="card-body table-responsive">
            <table class="table table-sm table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date de naissance</th>
                        <th>Lieu de naissance</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="membre_nom">-</td>
                        <td id="membre_prenom">-</td>
                        <td id="membre_date_naissance">-</td>
                        <td id="membre_lieu_naissance">-</td>
                    </tr>
                </tbody>
                <thead class="table-light">
                    <tr>
                        <th>Adresse</th>
                        <th>Contacts</th>
                        <th>Type de pièce</th>
                        <th>Numéro de la pièce</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="membre_adresse">-</td>
                        <td id="membre_contacts">-</td>
                        <td id="membre_type_piece">-</td>
                        <td id="membre_numero_piece">-</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Informations du compte --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-secondary text-white">
            <i class="fas fa-wallet"></i> Informations du compte
        </div>
        <div class="card-body table-responsive">
            <table class="table table-sm table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Type de compte</th>
                        <th>Numéro de compte</th>
                        <th>Solde</th>
                        <th>Crédits déjà contractés</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="compte_type">-</td>
                        <td id="compte_numero">-</td>
                        <td id="compte_solde">-</td>
                        <td id="compte_nombre_credits">-</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Cautions --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-warning">
            <i class="fas fa-user-shield"></i> Informations des cautions
        </div>
        <div class="card-body">
            <div id="cautions-wrapper">
                <div class="caution-item border p-3 mb-2 rounded bg-light">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][nom]" placeholder="Nom" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][prenom]" placeholder="Prénom" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <input type="text" name="cautions[0][numero_piece]" placeholder="N° pièce" class="form-control">
                        </div>
                        <div class="col-md-8 mt-2">
                            <input type="text" name="cautions[0][adresse]" placeholder="Adresse" class="form-control">
                        </div>
                        <div class="col-md-4 mt-2">
                            <input type="text" name="cautions[0][contact]" placeholder="Contact" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <button type="button" id="add-caution" class="btn btn-success mt-2">
                <i class="fas fa-plus"></i> Ajouter une caution
            </button>
        </div>
    </div>

    {{-- Crédit --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-success text-white">
            <i class="fas fa-coins"></i> Préparation du crédit
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Montant demandé</label>
                    <input type="number" id="montant_demande" name="montant_demande" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Taux (%)</label>
                    <input type="number" step="0.01" name="taux_interet" id="taux_interet" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Durée (mois)</label>
                    <input type="number" name="duree" id="duree" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Périodicité</label>
                    <select name="periodicite" id="periodicite" class="form-control" required>
                        @foreach(['hebdomadaire','mensuel','trimestriel','semestriel','unique'] as $p)
                            <option value="{{ $p }}">{{ ucfirst($p) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Type d’intérêt</label>
                    <select name="type_interet" id="type_interet" class="form-control" required>
                        <option value="degressif">Dégressif</option>
                        <option value="lineaire">Linéaire</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Objet</label>
                    <input type="text" name="objet_credit" class="form-control">
                </div>
            </div>

            {{-- Champs calculés --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Frais dossier</label>
                    <input type="number" step="0.01" name="frais_dossier" id="frais_dossier" class="form-control" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Épargne nantie</label>
                    <input type="number" step="0.01" name="epargne_nantie" id="epargne_nantie" class="form-control" readonly>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Assurance</label>
                    <input type="number" step="0.01" name="assurance" id="assurance" class="form-control" readonly>
                </div>
            </div>

            {{-- Type de crédit + Déblocage --}}
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">Type de crédit</label>
                    <select name="type_credit" id="type_credit" class="form-control" required>
                        <option value="ordinaire">Crédit ordinaire</option>
                        <option value="credit1+1">Crédit 1 + 1</option>
                        <option value="kpekpedehun">Crédit Kpékpédehun</option>
                        <option value="credit_scolaire">Crédit scolaire</option>
                        <option value="autre">Autre</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold">Date déblocage</label>
                    <input type="date" name="date_deblocage" class="form-control">
                </div>
            </div>
        </div>
    </div>

    {{-- Tableau d’amortissement --}}
    <div class="card mb-3 shadow-sm">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-table"></i> Tableau d’amortissement
        </div>
        <div class="card-body bg-light">
            <div id="tableau_amortissement" class="table-responsive">
                <small>Le tableau sera généré automatiquement après saisie du montant et de la durée.</small>
            </div>
            <div id="resume_amortissement" class="mt-2 fw-bold"></div>
        </div>
    </div>

    {{-- Boutons --}}
    <div class="text-end">
        <button type="submit" class="btn btn-success">
            <i class="fas fa-save"></i> Enregistrer
        </button>
        <a href="{{ route('credits.index') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Annuler
        </a>
    </div>
</form>



@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    function safe(val) {
        return (val !== null && val !== undefined && val !== '') ? val : '-';
    }

    // Recherche membre
    document.getElementById('btn-rechercher').addEventListener('click', function() {
        let numero = document.getElementById('numero_compte').value.trim();
        if (!numero) return alert("Veuillez saisir un numéro de compte");

        fetch(`/api/membres/find-by-compte/${numero}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // ⚡ récupération du compte_id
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

                    // Infos compte
                    document.getElementById('compte_type').innerText = safe(data.compte.type);
                    document.getElementById('compte_numero').innerText = safe(data.compte.numero_compte);
                    document.getElementById('compte_solde').innerText = safe(data.compte.solde);
                    document.getElementById('compte_nombre_credits').innerText = (data.compte.credit_en_cours ?? 0) + (data.compte.credit_solde ?? 0);

                } else {
                    // reset
                    document.querySelectorAll('#table_info_membre td, #table_info_compte td').forEach(td => td.innerText = '-');
                    document.getElementById('membre_id').value = '';
                    document.getElementById('membre_moral_id').value = '';
                    document.getElementById('compte_id').value = '';
                }
            });
    });

    // ⚡ le reste de ton script (calcul amortissement, ajout caution, etc.) reste inchangé

    
// Calcul automatique des champs et amortissement
        function calculerCredit() {
            let montant = parseFloat(document.getElementById('montant_demande').value) || 0;
            let duree = parseInt(document.getElementById('duree').value) || 0;
            let tauxAnnuel = parseFloat(document.getElementById('taux_interet').value) || 0;
            let type = document.getElementById('type_interet').value;

            // Conversion en taux mensuel réel
            let tauxMensuel = Math.pow(1 + tauxAnnuel/100, 1/12) - 1;

            // Frais
            document.getElementById('frais_dossier').value = (montant * 0.015).toFixed(2);
            document.getElementById('epargne_nantie').value = (montant * 0.3).toFixed(2);
            document.getElementById('assurance').value = (montant * 0.0007 * duree).toFixed(2);

            // Tableau amortissement
            let html = '<table class="table table-sm table-bordered"><thead><tr><th>#</th><th>Capital</th><th>Intérêt</th><th>Échéance</th><th>Reste</th></tr></thead><tbody>';
            let reste = montant;

            // Totaux
            let totalCapital = 0;
            let totalInteret = 0;
            let totalEcheance = 0;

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

            // Ligne totalisation dans le tableau
            html += `<tr class="table-secondary fw-bold">
                        <td>Total</td>
                        <td>${totalCapital.toFixed(2)}</td>
                        <td>${totalInteret.toFixed(2)}</td>
                        <td>${totalEcheance.toFixed(2)}</td>
                        <td>-</td>
                    </tr>`;
            html += '</tbody></table>';

            document.getElementById('tableau_amortissement').innerHTML = html;

            // Résumé en dessous du tableau
            let resumeHtml = `<div class="mt-2 fw-bold">
                                Total intérêts payés : ${totalInteret.toFixed(2)} | 
                                Coût total du crédit : ${(totalCapital + totalInteret).toFixed(2)}
                            </div>`;
            document.getElementById('resume_amortissement').innerHTML = resumeHtml;
        }

        ['montant_demande','duree','taux_interet','type_interet'].forEach(id => {
            document.getElementById(id).addEventListener('input', calculerCredit);
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        let cautionIndex = 1; // car [0] existe déjà

        document.getElementById("add-caution").addEventListener("click", function () {
            let wrapper = document.getElementById("cautions-wrapper");

            let cautionHtml = `
            <div class="caution-item border p-2 mb-2 rounded">
                <div class="form-row">
                    <div class="col-md-4">
                        <input type="text" name="cautions[${cautionIndex}][nom]" placeholder="Nom" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="cautions[${cautionIndex}][prenom]" placeholder="Prénom" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="cautions[${cautionIndex}][numero_piece]" placeholder="N° pièce" class="form-control">
                    </div>
                </div>
                <div class="form-row mt-2">
                    <div class="col-md-8">
                        <input type="text" name="cautions[${cautionIndex}][adresse]" placeholder="Adresse" class="form-control">
                    </div>
                    <div class="col-md-4">
                        <input type="text" name="cautions[${cautionIndex}][contact]" placeholder="Contact" class="form-control">
                    </div>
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
