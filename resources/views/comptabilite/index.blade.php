@extends('adminlte::page')

@section('title', 'Comptabilité')

@section('content')
<div class="container mt-4">
    {{-- Titre principal amélioré --}}
    <h2 class="mb-4 text-center text-success font-weight-bold" style="font-style: italic; text-decoration: underline; font-size: 1.75rem;">
        ⚙️ Paramétrages Comptabilité & Plan Comptable Général
    </h2>

    {{-- Barre d'action rapide (facultative) --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="#" class="btn btn-success mr-2"><i class="fas fa-plus-circle"></i> Ajouter Classe</a>
        <a href="#" class="btn btn-primary"><i class="fas fa-file-export"></i> Export Plan Comptable</a>
    </div>

    {{-- Nav Tabs --}}
    <ul class="nav nav-tabs nav-justified bg-light rounded shadow-sm" id="comptaTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="classes-tab" data-toggle="tab" href="#classes" role="tab" title="Voir les classes comptables">
                <i class="fas fa-layer-group"></i> Classes Comptables
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="categories-tab" data-toggle="tab" href="#categories" role="tab" title="Voir les catégories comptables">
                <i class="fas fa-tags"></i> Catégories Comptables
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="souscomptes-tab" data-toggle="tab" href="#souscomptes" role="tab" title="Voir les sous-catégories et comptes">
                <i class="fas fa-sitemap"></i> Sous-Catégories & Comptes
            </a>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content mt-3" id="comptaTabsContent">
        <div class="tab-pane fade show active" id="classes" role="tabpanel" aria-labelledby="classes-tab">
            <livewire:comptabilite.classes-comptables />
        </div>
        <div class="tab-pane fade" id="categories" role="tabpanel" aria-labelledby="categories-tab">
            <livewire:comptabilite.categories-comptables />
        </div>
        <div class="tab-pane fade" id="souscomptes" role="tabpanel" aria-labelledby="souscomptes-tab">
            <livewire:comptabilite.sous-categories-comptables />
        </div>
    </div>
</div>

{{-- Styles personnalisés --}}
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
