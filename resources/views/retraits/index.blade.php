@extends('adminlte::page')

@section('title', 'Retrait')

@section('content_header')
    <h1 class="text-center text-primary mb-4">💸 Interface de Retrait</h1>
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

    {{-- Section compte + client + retrait --}}
    <div id="section-retrait" class="d-none">
        <div class="row">
            {{-- Colonne 1 : Informations Compte --}}
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white"><i class="fas fa-university"></i> Informations du Compte</div>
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
                    <div class="card-header text-center font-weight-bold bg-success text-white">Information client</div>
                    <div class="card-body">
                        <div class="row">
                            {{-- Photo à gauche --}}
                            <div class="col-md-4 d-flex justify-content-center align-items-center">
                                <div style="border: 2px solid green; padding: 5px;">
                                    <img id="info-photo" src="https://via.placeholder.com/140x180?text=Photo" alt="Photo client" width="140" height="180">
                                </div>
                            </div>

                            {{-- Infos texte à droite --}}
                            <div class="col-md-8">
                                <div style="border: 1px solid #000; padding: 10px;">
                                    <p><strong>Nom et Prénom :</strong> <span id="info-nom"></span> <span id="info-prenom"></span></p>
                                    <p><strong>Date de naissance :</strong> <span id="info-naissance"></span></p>
                                    <p><strong>Numéro de la carte/passeport :</strong> <span id="info-carte"></span></p>
                                    <p><strong>Date d’émission :</strong> <span id="info-emission"></span></p>
                                    <p><strong>Date d’expiration :</strong> <span id="info-expiration"></span></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Formulaire de retrait --}}
        <form id="form-retrait" class="card p-3 shadow-sm mt-3">
            @csrf
            <input type="hidden" name="compte_id" id="compte_id">
            <h5 class="mb-3 text-danger"><i class="fas fa-hand-holding-usd"></i> Effectuer un Retrait</h5>
            <div class="form-group mb-2">
                <label for="montant"><strong>Montant à retirer</strong></label>
                <input type="number" name="montant" id="montant" class="form-control" required min="1" placeholder="Ex : 5000">
            </div>
            <div class="form-group mb-3">
                <label for="motif"><strong>Motif (optionnel)</strong></label>
                <textarea name="motif" id="motif" class="form-control" rows="2" placeholder="Ex : Retrait pour achat..."></textarea>
            </div>
            <button type="submit" class="btn btn-danger btn-lg w-100">💸 Confirmer le retrait</button>
        </form>
    </div>
@stop

@section('js')
<script>
    // Recherche de compte
    $('#form-recherche').on('submit', function(e) {
        e.preventDefault();
        $('#error-message, #success-message').addClass('d-none');

        $.ajax({
            url: "{{ route('retraits.ajax.rechercher') }}",
            method: "POST",
            data: {
                numero_compte: $('#numero_compte').val(),
                _token: "{{ csrf_token() }}"
            },
            success: function(data) {
                $('#section-retrait').removeClass('d-none');

                // Infos Compte
                $('#info-numero').text(data.numero_compte);
                $('#info-type').text(data.type);
                $('#info-solde').html('<strong class="text-success">' + data.solde + '</strong>');
                $('#compte_id').val(data.id);

                // Infos Client
                $('#info-nom').text(data.nom);
                $('#info-prenom').text(data.prenom);
                $('#info-naissance').text(data.date_naissance);
                $('#info-carte').text(data.numero_carte);
                $('#info-emission').text(data.date_emission);
                $('#info-expiration').text(data.date_expiration);

                if (data.photo) {
                    $('#info-photo').attr('src', '/storage/' + data.photo);
                } else {
                    $('#info-photo').attr('src', 'https://via.placeholder.com/140x180?text=Pas+de+photo');
                }
            },
            error: function(xhr) {
                $('#section-retrait').addClass('d-none');
                $('#error-message').removeClass('d-none').text(xhr.responseJSON.error);
            }
        });
    });

    // Soumission du retrait
    $('#form-retrait').on('submit', function(e) {
        e.preventDefault();
        $('#error-message, #success-message').addClass('d-none');

        $.ajax({
            url: "{{ route('retraits.ajax.store') }}",
            method: "POST",
            data: {
                compte_id: $('#compte_id').val(),
                montant: $('#montant').val(),
                motif: $('#motif').val(),
                _token: "{{ csrf_token() }}"
            },
            success: function(response) {
            $('#info-solde').html('<strong class="text-success">' + response.new_solde + '</strong>');
            $('#form-retrait')[0].reset();
            $('#success-message')
                .removeClass('d-none')
                .html(response.message + '<br><a href="' + response.pdf_url + '" target="_blank" class="btn btn-sm btn-outline-success mt-2">📄 Voir le reçu PDF</a>');
             
            },
            error: function(xhr) {
                const error = xhr.responseJSON.error || 'Erreur lors du retrait';
                $('#error-message').removeClass('d-none').text(error);
            }
        });
    });
</script>
@stop
