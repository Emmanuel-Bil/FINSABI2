@extends('adminlte::page')

@section('title', 'Dépôt')

@section('content_header')
    <h1 class="text-center text-success mb-4">💰 Interface de Dépôt</h1>
@stop

@section('content')
    <div id="success-message" class="alert alert-success d-none"></div>
    <div id="error-message" class="alert alert-danger d-none"></div>

    {{-- Formulaire de recherche --}}
    <form id="form-recherche" class="card p-3 shadow-sm mb-4">
        @csrf
        <div class="form-group">
            <label for="numero_compte"><strong>🔎 Numéro de compte</strong></label>
            <input type="text" id="numero_compte" name="numero_compte" class="form-control" placeholder="Ex : 001X000123" required>
        </div>
        <button type="submit" class="btn btn-primary mt-2 w-100">Rechercher le compte</button>
    </form>

    {{-- Section dépôt --}}
    <div id="section-depot" class="d-none">
        <div class="row">
            {{-- Colonne 1 : Informations Compte --}}
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">Informations du Compte</div>
                    <div class="card-body">
                        <p><strong>Numéro :</strong> <span class="badge bg-secondary" id="info-numero"></span></p>
                        <p><strong>Type :</strong> <span class="badge bg-warning text-dark" id="info-type"></span></p>
                        <p><strong>Solde actuel :</strong> <span class="text-success fw-bold" id="info-solde"></span> <small>F CFA</small></p>
                    </div>
                </div>
            </div>

            {{-- Colonne 2 : Informations Client --}}
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">Information client</div>
                    <div class="card-body d-flex">
                        <div style="border: 2px solid green; padding: 5px; margin-right: 10px;">
                            <img id="info-photo" src="https://via.placeholder.com/140x180?text=Photo" width="140" height="180">
                        </div>
                        <div>
                            <p><strong>Nom et Prénom :</strong> <span id="info-nom"></span> <span id="info-prenom"></span></p>
                            <p><strong>Date de naissance :</strong> <span id="info-naissance"></span></p>
                            <p><strong>Numéro carte :</strong> <span id="info-carte"></span></p>
                            <p><strong>Date émission :</strong> <span id="info-emission"></span></p>
                            <p><strong>Date expiration :</strong> <span id="info-expiration"></span></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire de dépôt --}}
        <form id="form-depot" class="card p-3 shadow-sm mt-3">
            @csrf
            <input type="hidden" name="compte_id" id="compte_id">
            <h5 class="mb-3 text-success"><i class="fas fa-money-bill-wave"></i> Ajouter un dépôt</h5>

            {{-- Billetage --}}
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Valeur billet</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="billetage-body">
                    <tr>
                        <td>
                            <select class="form-control valeur">
                                <option value="10000">10 000</option>
                                <option value="5000">5 000</option>
                                <option value="2000">2 000</option>
                                <option value="1000">1 000</option>
                                <option value="500">500</option>
                            </select>
                        </td>
                        <td><input type="number" class="form-control quantite" min="1" value="1"></td>
                        <td class="total">10000</td>
                        <td><button type="button" class="btn btn-danger btn-sm remove-row">🗑</button></td>
                    </tr>
                </tbody>
            </table>
            <button type="button" id="add-row" class="btn btn-sm btn-outline-primary">➕ Ajouter billet</button>

            <div class="mt-3">
                <h4>Total dépôt : <span id="montant-total" class="text-primary">0</span> F CFA</h4>
            </div>

            <div class="form-group mt-3">
                <label for="motif">Motif (optionnel)</label>
                <textarea name="motif" id="motif" class="form-control" rows="2"></textarea>
            </div>
            <button type="submit" class="btn btn-success btn-lg w-100">✅ Confirmer le dépôt</button>
        </form>
    </div>
@stop

@section('js')
<script>
    function recalculerTotal() {
        let total = 0;
        $('#billetage-body tr').each(function() {
            const valeur = parseInt($(this).find('.valeur').val());
            const quantite = parseInt($(this).find('.quantite').val());
            const sousTotal = valeur * quantite;
            $(this).find('.total').text(sousTotal);
            total += sousTotal;
        });
        $('#montant-total').text(total);
    }

    // Ajouter ligne
    $('#add-row').click(function() {
        $('#billetage-body').append(`
            <tr>
                <td>
                    <select class="form-control valeur">
                        <option value="10000">10 000</option>
                        <option value="5000">5 000</option>
                        <option value="2000">2 000</option>
                        <option value="1000">1 000</option>
                        <option value="500">500</option>
                    </select>
                </td>
                <td><input type="number" class="form-control quantite" min="1" value="1"></td>
                <td class="total">10000</td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">🗑</button></td>
            </tr>
        `);
    });

    // Supprimer ligne
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        recalculerTotal();
    });

    // Recalculer si valeur/quantité change
    $(document).on('change', '.valeur, .quantite', recalculerTotal);

    // Recherche de compte
    $('#form-recherche').on('submit', function(e) {
        e.preventDefault();
        $.post("{{ route('depots.ajax.rechercher') }}", {
            numero_compte: $('#numero_compte').val(),
            _token: "{{ csrf_token() }}"
        })
        .done(function(data) {
            $('#section-depot').removeClass('d-none');
            $('#info-numero').text(data.numero_compte);
            $('#info-type').text(data.type);
            $('#info-solde').text(data.solde);
            $('#compte_id').val(data.id);
            $('#info-nom').text(data.nom);
            $('#info-prenom').text(data.prenom);
            $('#info-naissance').text(data.date_naissance);
            $('#info-carte').text(data.numero_carte);
            $('#info-emission').text(data.date_emission);
            $('#info-expiration').text(data.date_expiration);
            $('#info-photo').attr('src', data.photo ? '/storage/' + data.photo : 'https://via.placeholder.com/140x180?text=Pas+de+photo');
        })
        .fail(function(xhr) {
            $('#error-message').removeClass('d-none').text(xhr.responseJSON.error);
            $('#section-depot').addClass('d-none');
        });
    });

    // Soumission dépôt
    $('#form-depot').on('submit', function(e) {
        e.preventDefault();
        let lignes = [];
        $('#billetage-body tr').each(function() {
            lignes.push({
                valeur: parseInt($(this).find('.valeur').val()),
                quantite: parseInt($(this).find('.quantite').val())
            });
        });

        $.post("{{ route('depots.ajax.store') }}", {
            compte_id: $('#compte_id').val(),
            billetage: lignes,
            motif: $('#motif').val(),
            _token: "{{ csrf_token() }}"
        })
        .done(function(response) {
            $('#info-solde').text(response.new_solde);
            $('#success-message').removeClass('d-none').html(response.message + '<br><a href="' + response.pdf_url + '" target="_blank" class="btn btn-sm btn-outline-success mt-2">📄 Voir reçu</a>');
            $('#form-depot')[0].reset();
            $('#billetage-body').html('');
            recalculerTotal();
        })
        .fail(function(xhr) {
            $('#error-message').removeClass('d-none').text(xhr.responseJSON.error);
        });
    });

    recalculerTotal();
</script>
@stop
