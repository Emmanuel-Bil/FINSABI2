@extends('adminlte::page')



@section('title', 'Comptabilité Générale')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center text-success font-weight-bold" style="font-style: italic; text-decoration: underline; font-size: 1.75rem;">
        📚 Gestion Comptable – Journaux, Écritures, Ratios
    </h2>

    <div class="d-flex justify-content-end mb-3">
        <a href="#" class="btn btn-success mr-2"><i class="fas fa-plus"></i> Nouvelle Écriture</a>
        <a href="#" class="btn btn-primary"><i class="fas fa-file-pdf"></i> Export PDF</a>
    </div>

    <ul class="nav nav-tabs nav-justified bg-light rounded shadow-sm" id="comptaTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="journaux-tab" data-toggle="tab" href="#journaux" role="tab" title="Afficher les journaux comptables">
                <i class="fas fa-book"></i> Journaux
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="ecritures-tab" data-toggle="tab" href="#ecritures" role="tab" title="Afficher les écritures comptables">
                <i class="fas fa-pen-nib"></i> Écritures
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="lignes-tab" data-toggle="tab" href="#lignes" role="tab" title="Afficher les lignes d’écritures">
                <i class="fas fa-align-justify"></i> Lignes
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="ratios-tab" data-toggle="tab" href="#ratios" role="tab" title="Afficher les indicateurs et ratios">
                <i class="fas fa-chart-line"></i> Ratios
            </a>
        </li>
    </ul>

    <div class="tab-content mt-3" id="comptaTabsContent">
        <div class="tab-pane fade show active" id="journaux" role="tabpanel">
            <livewire:comptabilite.journaux-component />
        </div>
        <div class="tab-pane fade" id="ecritures" role="tabpanel">
            <livewire:comptabilite.ecritures-component />
        </div>
        <div class="tab-pane fade" id="lignes" role="tabpanel">
            <livewire:comptabilite.lignes-ecritures-component />
        </div>
        <div class="tab-pane fade" id="ratios" role="tabpanel">
            <livewire:comptabilite.ratios-component />
        </div>
    </div>
</div>

{{-- Ajout de style personnalisé --}}
<style>
    .nav-tabs .nav-link.active {
        background-color: #28a745;
        color: white !important;
        font-weight: bold;
    }
    .nav-tabs .nav-link {
        color: #555;
        font-weight: 500;
    }
    .tab-content {
        background-color: #f8f9fa;
        border: 1px solid #dee2e6;
        padding: 20px;
        border-radius: 0 0 5px 5px;
    }
</style>
@endsection
