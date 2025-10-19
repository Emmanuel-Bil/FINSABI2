@extends('adminlte::page')

@section('title', 'Comptabilité')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Comptabilité – Plan Comptable Général</h2>

    {{-- Nav Tabs --}}
    <ul class="nav nav-tabs" id="comptaTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="classes-tab" data-toggle="tab" href="#classes" role="tab">Classes</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="categories-tab" data-toggle="tab" href="#categories" role="tab">Catégories</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" id="souscomptes-tab" data-toggle="tab" href="#souscomptes" role="tab">Sous-catégories & Comptes</a>
        </li>
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content mt-3" id="comptaTabsContent">
        <div class="tab-pane fade show active" id="classes" role="tabpanel">
            <livewire:comptabilite.classes-comptables />
        </div>
        <div class="tab-pane fade" id="categories" role="tabpanel">
            <livewire:comptabilite.categories-comptables />
        </div>
        <div class="tab-pane fade" id="souscomptes" role="tabpanel">
            <livewire:comptabilite.sous-categories-comptables />
        </div>
    </div>
</div>
@endsection
