@extends('adminlte::page')

@section('title', 'Ajouter un Membre')

@section('content_header')
    <h1 class="text-success">Ajouter un Membre</h1>
@stop

@section('content')
    <form action="{{ route('membres.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        @include('membres.partials.form', ['membre' => null])

        <button type="submit" class="btn btn-success">✅ Enregistrer</button>
    </form>
@endsection
