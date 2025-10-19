@extends('adminlte::page')

@section('title', 'Créer un produit')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="text-primary">Ajouter un produit / service</h1>
        
    </div>
@stop


@section('content')
    <div id="alert-success" class="alert alert-success d-none" role="alert"></div>
    <div id="alert-error" class="alert alert-danger d-none" role="alert"></div>

    <form id="form-produit" method="POST" action="{{ route('produits.store') }}">
        @csrf

        <div class="mb-3">
            <label for="nom" class="form-label">Nom du produit/service</label>
            <input type="text" class="form-control" name="nom" id="nom" autocomplete="off">
            <div class="invalid-feedback" id="error-nom"></div>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="number" step="0.01" min="0" class="form-control" name="prix" id="prix" autocomplete="off">
            <div class="invalid-feedback" id="error-prix"></div>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select name="type" id="type" class="form-select" required>
                <option value="produit" selected>Produit</option>
                <option value="service">Service</option>
            </select>
            <div class="invalid-feedback" id="error-type"></div>
        </div>

        <div class="mb-3" id="stock-container">
            <label for="stock" class="form-label">Stock initial</label>
            <input type="number" min="0" class="form-control" name="stock" id="stock" autocomplete="off">
            <div class="invalid-feedback" id="error-stock"></div>
        </div>

        <div class="mb-3">
            <label for="compte_comptable_id" class="form-label">Compte comptable</label>
            <select name="compte_comptable_id" id="compte_comptable_id" class="form-select" required>
                <option value="" disabled selected>-- Choisir un compte comptable --</option>
                @foreach($comptes as $compte)
                    <option value="{{ $compte->id }}">{{ $compte->code ?? '' }} - {{ $compte->libelle ?? $compte->nom }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" id="error-compte_comptable_id"></div>
        </div>

        <button type="submit" class="btn btn-primary" id="btn-submit">Enregistrer</button>
        <a href="{{ route('produits.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </form>

    <script>
        // Afficher/cacher champ stock selon type
        const typeSelect = document.getElementById('type');
        const stockContainer = document.getElementById('stock-container');

        function toggleStock() {
            if (typeSelect.value === 'service') {
                stockContainer.style.display = 'none';
                document.getElementById('stock').value = '';
            } else {
                stockContainer.style.display = 'block';
            }
        }
        toggleStock();
        typeSelect.addEventListener('change', toggleStock);

        // Gestion submit AJAX
        const form = document.getElementById('form-produit');
        const btnSubmit = document.getElementById('btn-submit');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            // Reset affichage erreurs
            ['nom', 'prix', 'type', 'stock', 'compte_comptable_id'].forEach(field => {
                const input = document.querySelector(`[name=${field}]`);
                if(input) {
                    input.classList.remove('is-invalid');
                }
                const errDiv = document.getElementById('error-' + field);
                if (errDiv) {
                    errDiv.textContent = '';
                }
            });
            document.getElementById('alert-success').classList.add('d-none');
            document.getElementById('alert-error').classList.add('d-none');
            document.getElementById('alert-success').textContent = '';
            document.getElementById('alert-error').textContent = '';

            // Disable le bouton pendant la requête
            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Enregistrement...';

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name=_token]').value,
                    'Accept': 'application/json',
                },
                body: formData,
            })
            .then(async response => {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Enregistrer';

                if (!response.ok) {
                    // Erreur 422 validation ou autre
                    const data = await response.json().catch(() => ({}));
                    if (response.status === 422 && data.errors) {
                        for (const [field, messages] of Object.entries(data.errors)) {
                            const input = document.querySelector(`[name=${field}]`);
                            if (input) input.classList.add('is-invalid');

                            const errorDiv = document.getElementById('error-' + field);
                            if (errorDiv) errorDiv.textContent = messages[0];
                        }
                    } else {
                        document.getElementById('alert-error').textContent = data.message || 'Une erreur est survenue.';
                        document.getElementById('alert-error').classList.remove('d-none');
                    }
                    throw new Error('Validation failed');
                }

                return response.json();
            })
            .then(data => {
                if(data.success) {
                    document.getElementById('alert-success').textContent = data.message;
                    document.getElementById('alert-success').classList.remove('d-none');
                    form.reset();
                    toggleStock();
                } else {
                    document.getElementById('alert-error').textContent = data.message || 'Une erreur est survenue.';
                    document.getElementById('alert-error').classList.remove('d-none');
                }
            })
            .catch(() => {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Enregistrer';
                // Si erreur non gérée avant
                if(document.getElementById('alert-error').classList.contains('d-none')) {
                    document.getElementById('alert-error').textContent = 'Une erreur est survenue, veuillez réessayer.';
                    document.getElementById('alert-error').classList.remove('d-none');
                }
            });
        });
    </script>
@stop
