@extends('adminlte::page')

@section('title', 'Modifier crédit')

@section('content_header')
    <h1>Modifier le crédit {{ $credit->numero_dossier }}</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            @include('credits.partials.form', [
                'action' => route('credits.update', $credit),
                'method' => 'PUT',
                'credit' => $credit,
                'membres' => $membres,
                'membresMoraux' => $membresMoraux
            ])
        </div>
    </div>
@stop
