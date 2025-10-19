@extends('adminlte::page')

@section('title', 'Journaux Comptables')

@section('content')
    <div class="container mt-4">
        <h3>🗂 Gestion des Journaux Comptables</h3>
        <livewire:comptabilite.journaux-component />
    </div>
@endsection
