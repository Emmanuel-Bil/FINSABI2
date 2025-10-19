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

        {{-- 🏦 Choix du type de compte --}}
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

        {{-- 🔍 Recherche du compte --}}
        <div class="card shadow mb-4">
            <div class="card-header bg-gradient-primary text-white">🔍 Recherche du compte</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-5">
                        <label>Numéro de compte</label>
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
        <div id="infos-membre" class="d-none">
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-success text-white">👤 Informations du membre</div>
                <div class="card-body row">
                    <input type="hidden" name="compte_id" id="compte_id">

                    <div class="col-md-4">
                        <label>Nom & Prénom</label>
                        <input type="text" id="nom_prenom" class="form-control" disabled>
                    </div>
                    <div class="col-md-3">
                        <label>Contact</label>
                        <input type="text" id="contact" class="form-control" disabled>
                    </div>
                    <div class="col-md-3">
                        <label>Pièce d’identité</label>
                        <input type="text" id="piece" class="form-control" disabled>
                    </div>
                    <div class="col-md-3">
                        <label>Date de délivrance</label>
                        <input type="date" id="date_delivrance" class="form-control" disabled>
                    </div>
                    <div class="col-md-3">
                        <label>Date d’expiration</label>
                        <input type="date" id="date_expiration" class="form-control" disabled>
                    </div>

                    <div class="col-md-2">
                        <label>Photo</label><br>
                        <img id="photo" src="" alt="Photo" class="img-thumbnail" width="80">
                    </div>
                </div>
            </div>

            {{-- 💸 Montant à retirer --}}
            <div class="card shadow mb-4">
                <div class="card-header bg-gradient-warning text-white">💰 Montant à retirer</div>
                <div class="card-body row">
                    <div class="col-md-6">
                        <label>Montant</label>
                        <input type="number" name="montant" class="form-control" min="100" required>
                    </div>
                    <div class="col-md-6">
                        <label>Motif (optionnel)</label>
                        <input type="text" name="motif" class="form-control">
                    </div>
                </div>
                <div class="text-end m-3">
                    <button type="submit" class="btn btn-danger">✅ Valider le retrait</button>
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

    btn.addEventListener('click', () => {
        const type = typeCompteInput.value;
        const numero = numeroInput.value;

        if (!type || !numero) return alert("Veuillez choisir un type et entrer un numéro de compte.");

        fetch(`/api/compte-par-numero?type=${type}&numero=${numero}`)
            .then(res => res.json())
            .then(data => {
                if (data.error) return alert(data.message);

                document.getElementById('infos-membre').classList.remove('d-none');
                document.getElementById('compte_id').value = data.id;
                document.getElementById('nom_prenom').value = `${data.membre.nom} ${data.membre.prenom}`;
                document.getElementById('contact').value = data.membre.contact1;
                document.getElementById('piece').value = data.membre.numero_piece ?? 'N/A';
                document.getElementById('date_delivrance').value = data.membre.date_delivrance_piece ?? '';
                document.getElementById('date_expiration').value = data.membre.date_expiration_piece ?? '';
                document.getElementById('photo').src = data.membre.photo_url ?? '/images/default.png';
            })
            .catch(() => alert("❌ Compte introuvable."));
    });
</script>
@stop
