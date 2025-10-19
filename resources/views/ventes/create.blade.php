@extends('adminlte::page')

@section('title', 'Enregistrer une vente')

@section('content_header')
    <h1 class="text-center text-primary mb-4">Nouvelle vente</h1>
@stop

@section('content')
<div class="container" style="max-width: 650px;">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div id="alert-error" class="alert alert-danger d-none"></div>

    <form id="form-vente" method="POST" action="{{ route('ventes.store') }}">
        @csrf

        <div class="row g-3 align-items-end mb-3">
            <div class="col-8">
                <label for="produit_id" class="form-label fw-semibold">Produit / Service</label>
                <select id="produit_id" class="form-select" aria-label="Choisir un produit">
                    <option value="" disabled selected>-- Choisir un produit --</option>
                    @foreach($produits as $produit)
                        <option 
                            value="{{ $produit->id }}" 
                            data-prix="{{ $produit->prix }}" 
                            data-nom="{{ $produit->nom }}"
                            data-type="{{ $produit->type }}"
                        >
                            {{ $produit->nom }} ({{ ucfirst($produit->type) }}) — {{ number_format($produit->prix, 2, ',', ' ') }} FCFA
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-3">
                <label for="quantite" class="form-label fw-semibold">Quantité</label>
                <input type="number" id="quantite" min="1" value="1" class="form-control" aria-label="Quantité">
            </div>

            <div class="col-1 d-grid">
                <button type="button" id="btn-ajouter" class="btn btn-success" title="Ajouter au panier" aria-label="Ajouter au panier">+</button>
            </div>
        </div>

        <hr>

        <h5 class="mb-3">Panier</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle text-center" id="table-panier" style="font-size: 0.9rem;">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th>Type</th>
                        <th>Prix Unitaire (FCFA)</th>
                        <th>Quantité</th>
                        <th>Total (FCFA)</th>
                        <th style="width: 30px;">🗑️</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="6" class="text-muted fst-italic">Aucun produit ajouté</td></tr>
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4" class="text-end">Total Général :</td>
                        <td id="total-general">0,00</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mb-3">
            <label for="date_vente" class="form-label fw-semibold">Date de vente</label>
            <input type="date" name="date_vente" id="date_vente" value="{{ old('date_vente', date('Y-m-d')) }}" class="form-control" required aria-required="true">
        </div>

        <div class="mb-4">
            <label for="commercial_id" class="form-label fw-semibold">Commercial</label>
            <select name="commercial_id" id="commercial_id" class="form-select" required aria-required="true">
                <option value="" disabled selected>-- Choisir un commercial --</option>
                @foreach($commerciaux as $commercial)
                    <option value="{{ $commercial->id }}" @selected(old('commercial_id') == $commercial->id)>{{ $commercial->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- Champ caché pour envoyer les produits en JSON --}}
        <input type="hidden" name="panier" id="panier">

        <button type="submit" class="btn btn-primary w-100 py-2 fs-5">Enregistrer la vente</button>
    </form>
</div>

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const produitSelect = document.getElementById('produit_id');
        const quantiteInput = document.getElementById('quantite');
        const btnAjouter = document.getElementById('btn-ajouter');
        const tbodyPanier = document.querySelector('#table-panier tbody');
        const totalGeneralElem = document.getElementById('total-general');
        const panierInput = document.getElementById('panier');
        const formVente = document.getElementById('form-vente');
        const alertError = document.getElementById('alert-error');

        let panier = [];

        function formatNumber(number) {
            return number.toFixed(2).replace('.', ',').replace(/\B(?=(\d{3})+(?!\d))/g, ' ');
        }

        function afficherPanier() {
            tbodyPanier.innerHTML = '';

            if (panier.length === 0) {
                tbodyPanier.innerHTML = '<tr><td colspan="6" class="text-center text-muted fst-italic">Aucun produit ajouté</td></tr>';
                totalGeneralElem.textContent = '0,00';
                panierInput.value = '';
                return;
            }

            let totalGeneral = 0;
            panier.forEach((item, index) => {
                const total = item.prix * item.quantite;
                totalGeneral += total;

                const tr = document.createElement('tr');

                tr.innerHTML = `
                    <td class="text-start">${item.nom}</td>
                    <td>${item.type.charAt(0).toUpperCase() + item.type.slice(1)}</td>
                    <td class="text-end">${formatNumber(item.prix)}</td>
                    <td class="text-end">${item.quantite}</td>
                    <td class="text-end">${formatNumber(total)}</td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-supprimer" data-index="${index}" aria-label="Supprimer l'article">×</button>
                    </td>
                `;

                tbodyPanier.appendChild(tr);
            });

            totalGeneralElem.textContent = formatNumber(totalGeneral);

            // Met à jour le champ caché en JSON
            panierInput.value = JSON.stringify(panier);
        }

        btnAjouter.addEventListener('click', () => {
            alertError.classList.add('d-none');
            const produitId = produitSelect.value;
            const quantite = parseInt(quantiteInput.value, 10);

            if (!produitId) {
                alertError.textContent = 'Veuillez choisir un produit.';
                alertError.classList.remove('d-none');
                return;
            }

            if (isNaN(quantite) || quantite < 1) {
                alertError.textContent = 'La quantité doit être au moins 1.';
                alertError.classList.remove('d-none');
                return;
            }

            // Récupérer données produit sélectionné
            const selectedOption = produitSelect.selectedOptions[0];
            const nom = selectedOption.getAttribute('data-nom');
            const type = selectedOption.getAttribute('data-type');
            const prix = parseFloat(selectedOption.getAttribute('data-prix'));

            // Si produit déjà dans le panier, on additionne les quantités
            const indexExistant = panier.findIndex(p => p.id == produitId);
            if (indexExistant !== -1) {
                panier[indexExistant].quantite += quantite;
            } else {
                panier.push({ id: produitId, nom, type, prix, quantite });
            }

            afficherPanier();

            // Reset sélection et quantité
            produitSelect.value = '';
            quantiteInput.value = 1;
        });

        tbodyPanier.addEventListener('click', (e) => {
            if (e.target.classList.contains('btn-supprimer')) {
                const index = e.target.getAttribute('data-index');
                panier.splice(index, 1);
                afficherPanier();
            }
        });

        formVente.addEventListener('submit', (e) => {
            if (panier.length === 0) {
                e.preventDefault();
                alertError.textContent = 'Le panier est vide. Veuillez ajouter au moins un produit.';
                alertError.classList.remove('d-none');
                return;
            }
        });

        afficherPanier();
    });
</script>
@stop

@endsection
