@extends('adminlte::page')

@section('title', 'Retrait')

@section('content_header')
    <h1 class="text-primary text-center">💸 Effectuer un Retrait</h1>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('retraits.store') }}" method="POST" id="form-retrait">
        @csrf

        {{-- 🏦 Type de compte --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-gradient-dark text-white">⚙️ Choix du type de compte</div>
            <div class="card-body">
                <div class="form-group">
                    <label for="type_compte">Type de compte</label>
                    <select name="type_compte" id="type_compte" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        <option value="epargne">Épargne</option>
                        <option value="tontine">Tontine</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- 🔍 Recherche --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-gradient-primary text-white">🔍 Recherche du compte</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label>Numéro ou Nom du compte</label>
                        <input type="text" id="numero_compte" class="form-control" placeholder="Ex: Z02072500001" required>
                    </div>
                    <div class="col-md-3">
                        <label>&nbsp;</label>
                        <button type="button" id="btn-rechercher" class="btn btn-info w-100">🔍 Rechercher</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- 👤 Infos du membre --}}
        {{-- 👤 Infos du membre --}}
<div id="infos-membre" class="d-none">
    <div class="card shadow mb-4">
        <div class="card-header bg-gradient-success text-white">👤 Informations du membre</div>
        <div class="card-body">
            <input type="hidden" name="compte_id" id="compte_id">

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Nom & Prénom</label>
                    <input type="text" id="nom_prenom" class="form-control" disabled>
                </div>
                <div class="col-md-4">
                    <label>Contact</label>
                    <input type="text" id="contact" class="form-control" disabled>
                </div>
                <div class="col-md-4">
                    <label>Pièce d’identité</label>
                    <input type="text" id="piece" class="form-control" disabled>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Date de délivrance</label>
                    <input type="date" id="date_delivrance" class="form-control" disabled>
                </div>
                <div class="col-md-4">
                    <label>Date d’expiration</label>
                    <input type="date" id="date_expiration" class="form-control" disabled>
                </div>
                <div class="col-md-4 text-center">
                    <label>Photo</label><br>
                    <img id="photo"
                         src="/images/default.png"
                         onerror="this.onerror=null;this.src='/images/default.png';"
                         class="img-thumbnail border"
                         style="width: 120px; height: 120px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>


            {{-- 💸 Montant --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-warning text-white">💰 Montant à retirer</div>
                <div class="card-body row">
                    <div class="col-md-6">
                        <label>Montant</label>
                        <input type="number" name="montant" id="montant" class="form-control" min="100" required>
                        <small id="solde-message" class="text-danger d-none"></small>
                    </div>
                    <div class="col-md-6">
                        <label>Motif (optionnel)</label>
                        <input type="text" name="motif" class="form-control">
                    </div>
                </div>
                <div class="text-end m-3">
                    <button type="submit" id="btn-submit" class="btn btn-danger">✅ Valider le retrait</button>
                </div>
            </div>
        </div>
    </form>
@stop

@section('js')
<script>
    const btn = document.getElementById('btn-rechercher');
    const typeCompteInput = document.getElementById('type_compte');
    const numeroInput = document.getElementById('numero_compte');
    const montantInput = document.getElementById('montant');
    const compteIdInput = document.getElementById('compte_id');
    const messageSolde = document.getElementById('solde-message');
    const formRetrait = document.getElementById('form-retrait');
    const btnSubmit = document.getElementById('btn-submit');

    btn.addEventListener('click', () => {
    const type = typeCompteInput.value.trim();
    const numero = numeroInput.value.trim();

    console.log('🔎 Requête vers API avec:', { type, numero }); // Ajouté ici

    if (!type || !numero) {
        alert("Veuillez choisir un type de compte et entrer un numéro.");
        return;
    }

    fetch(`/api/compte-par-numero?type=${type}&numero=${numero}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert(data.message);
                return;
            }

            document.getElementById('infos-membre').classList.remove('d-none');
            compteIdInput.value = data.id;
            document.getElementById('nom_prenom').value = `${data.membre.nom} ${data.membre.prenom}`;
            document.getElementById('contact').value = data.membre.contact1;
            document.getElementById('piece').value = data.membre.numero_piece ?? 'N/A';
            document.getElementById('date_delivrance').value = data.membre.date_delivrance_piece ?? '';
            document.getElementById('date_expiration').value = data.membre.date_expiration_piece ?? '';
            document.getElementById('photo').src = data.membre.photo
                ? `/storage/${data.membre.photo}`
                : '/images/default.png';
        })
        .catch(() => alert("❌ Compte introuvable ou erreur serveur."));
});


    montantInput.addEventListener('input', () => {
        const compteId = compteIdInput.value;
        const montant = parseFloat(montantInput.value);

        if (!compteId || isNaN(montant) || montant <= 0) return;

        fetch(`/api/check-solde/${compteId}?montant=${montant}`)
            .then(res => res.json())
            .then(data => {
                if (data.insuffisant) {
                    messageSolde.textContent = data.message;
                    messageSolde.classList.remove('d-none');
                    btnSubmit.disabled = true;
                } else {
                    messageSolde.textContent = '';
                    messageSolde.classList.add('d-none');
                    btnSubmit.disabled = false;
                }
            })
            .catch(() => {
                messageSolde.textContent = "❌ Impossible de vérifier le solde.";
                messageSolde.classList.remove('d-none');
                btnSubmit.disabled = true;
            });
    });

    formRetrait.addEventListener('submit', (e) => {
        if (!messageSolde.classList.contains('d-none')) {
            e.preventDefault();
            alert("❌ Le montant dépasse le solde disponible.");
        }
    });
</script>
@stop
