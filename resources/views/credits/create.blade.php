@extends('adminlte::page')

@section('title', 'Nouveau crédit')

@section('content_header')
    <h1>Créer un nouveau crédit</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @include('credits.partials.form', [
                'action' => route('credits.store'),
                'method' => 'POST',
                'credit' => null,
                'membres' => $membres,
                'membresMoraux' => $membresMoraux
            ])
        </div>
    </div>
@stop


