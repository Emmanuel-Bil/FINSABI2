@extends('adminlte::page')

@section('title', 'Détails du Membre')

@section('content_header')
    <h1 class="text-info">Détails du Membre</h1>
@stop

@section('content')
    <div class="card">
        <div class="card-body">
            <p><strong>Nom :</strong> {{ $membre->nom }}</p>
            <p><strong>Prénom :</strong> {{ $membre->prenom }}</p>
            <p><strong>Date de naissance :</strong> {{ $membre->date_naissance }}</p>
            <p><strong>Contact :</strong> {{ $membre->contact1 }}</p>
            <p><strong>Email :</strong> {{ $membre->email }}</p>
            <p><strong>Quartier :</strong> {{ $membre->quartier->nom ?? 'N/A' }}</p>

            @if ($membre->photo)
                <p><strong>Photo :</strong><br>
                    <img src="{{ asset('storage/' . $membre->photo) }}" width="150" class="img-thumbnail">
                </p>
            @endif
        </div>
    </div>
@endsection
