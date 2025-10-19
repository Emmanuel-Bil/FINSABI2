@extends('adminlte::page')

@section('title', 'Nouvelle Configuration Comptable')

@section('content_header')
    <h1 class="text-primary">
        <i class="fas fa-cogs"></i> Nouvelle Configuration Comptable
    </h1>
@stop

@section('content')
<div class="card shadow-lg">
    <div class="card-body">
        <form action="{{ route('configuration_comptable.store') }}" method="POST">
            @csrf

            <div class="row">
                {{-- Type d’opération --}}
                <div class="form-group mb-4 col-md-6">
                    <label for="operation_type_id" class="fw-bold">Type d'opération</label>
                    <select name="operation_type_id" id="operation_type_id" class="form-control select2-ajax" required>
                        <option value="">-- Sélectionner --</option>
                    </select>
                </div>

                {{-- Sens --}}
                <div class="form-group mb-4 col-md-6">
                    <label for="sens" class="fw-bold">Sens</label>
                    <select name="sens" id="sens" class="form-control select2" required>
                        <option value="DEBIT">DEBIT</option>
                        <option value="CREDIT">CREDIT</option>
                    </select>
                </div>

                {{-- Compte Comptable --}}
                <div class="form-group mb-4 col-md-6">
                    <label for="compte_comptable_id" class="fw-bold">Compte Comptable</label>
                    <select name="compte_comptable_id" id="compte_comptable_id" class="form-control select2-ajax" required>
                        <option value="">-- Sélectionner --</option>
                    </select>
                </div>

                {{-- Journal --}}
                <div class="form-group mb-4 col-md-6">
                    <label for="journal_id" class="fw-bold">Journal</label>
                    <select name="journal_id" id="journal_id" class="form-control select2" required>
                        <option value="">-- Sélectionner --</option>
                        @foreach(\App\Models\Journal::all() as $j)
                            <option value="{{ $j->id }}">{{ $j->intitule }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Formule --}}
            <div class="form-group mb-4">
                <label for="formule" class="fw-bold">Formule</label>
                <input type="text" name="formule" id="formule" class="form-control" value="montant">
            </div>

            {{-- Description --}}
            <div class="form-group mb-4">
                <label for="description" class="fw-bold">Description</label>
                <textarea name="description" id="description" rows="3" class="form-control"></textarea>
            </div>

            {{-- Boutons --}}
            <div class="d-flex justify-content-end mt-3">
                <a href="{{ route('configuration_comptable.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@stop

@section('css')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap4-theme@1.5.2/dist/select2-bootstrap4.min.css" rel="stylesheet" />

<style>
    /* Correction affichage Select2 Bootstrap4 */
    .select2-container--bootstrap4 .select2-selection--single {
        background-color: #fff;
        border: 1px solid #ced4da;
        border-radius: .25rem;
        height: calc(2.25rem + 2px); /* même hauteur que .form-control */
        padding: 0.375rem 0.75rem;
        display: flex;
        align-items: center;
    }
    .select2-container--bootstrap4 .select2-selection__rendered {
        color: #495057;
        line-height: 1.5 !important;
    }
    .select2-container--bootstrap4 .select2-selection__arrow {
        height: 100% !important;
        top: 0 !important;
        right: 0.75rem !important;
    }
</style>
@stop

@section('js')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(function () {
        // Type d’opération en AJAX
        $('#operation_type_id').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: "-- Sélectionner --",
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: '{{ route("api.operation-types") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term || '' };
                },
                processResults: function (data) {
                    return { results: data };
                }
            }
        });

        // Compte comptable en AJAX
        $('#compte_comptable_id').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: "-- Sélectionner --",
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: '{{ route("api.comptes-comptables") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { q: params.term || '' };
                },
                processResults: function (data) {
                    return { results: data };
                }
            }
        });

        // Sens & Journal en mode classique
        $('#sens, #journal_id').select2({
            theme: 'bootstrap4',
            width: '100%',
            placeholder: "-- Sélectionner --",
            allowClear: true
        });
    });
</script>
@stop
