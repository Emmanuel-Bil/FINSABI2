@extends('adminlte::page')

@section('title', 'Ajouter un pays')

@section('content_header')
    <h1 class="text-primary">➕ Ajouter un Pays</h1>
@stop

@section('content')
    <form action="{{ route('pays.store') }}" method="POST">
        @csrf
        @include('pays.form')
        <x-adminlte-button label="Enregistrer" theme="success" icon="fas fa-save" class="mt-3" />
        <a href="{{ route('pays.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </form>
@endsection
