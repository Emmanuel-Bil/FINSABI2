@extends('adminlte::page')

@section('title', 'Modifier un pays')

@section('content_header')
    <h1 class="text-warning">✏️ Modifier le Pays</h1>
@stop

@section('content')
    <form action="{{ route('pays.update', $pay) }}" method="POST">
        @csrf
        @method('PUT')
        @include('pays.form', ['pay' => $pay])
        <x-adminlte-button label="Mettre à jour" theme="warning" icon="fas fa-save" class="mt-3" />
        <a href="{{ route('pays.index') }}" class="btn btn-secondary mt-3">Retour</a>
    </form>
@endsection
