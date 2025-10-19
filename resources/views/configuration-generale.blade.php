@extends('adminlte::page')

@section('title', 'Configuration Générale')

@section('content_header')
    <h1 class="text-success text-center font-weight-bold" style="font-style: italic; text-decoration: underline;">
        ⚙️ Paramètres Généraux de l’Application
    </h1>
@stop

@section('content')
<div class="container mt-4">
    {{-- Message de succès Livewire --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fermer">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Composant Livewire dans une carte --}}
    <div class="card shadow-lg">
        <div class="card-header bg-success text-white">
            <h3 class="card-title"><i class="fas fa-cogs"></i> Modifier les Paramètres</h3>
        </div>
        <div class="card-body">
            <livewire:parametres-generaux-component />
        </div>
    </div>
</div>
@endsection
