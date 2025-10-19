@extends('adminlte::page')

@section('title', 'Liste des Souscriptions')

@section('content_header')
    <h1 class="text-green-700 font-bold text-lg text-center">Liste des Souscriptions</h1>
@stop

@section('content')
<div class="container">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="bg-success text-white text-center">
            <tr>
                <th>ID</th>
                <th>Membre</th>
                <th>Tontine</th>
                <th>Date</th>
                <th>Mise</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($souscriptions as $souscription)
                <tr>
                    <td>{{ $souscription->id }}</td>
                    <td>{{ $souscription->membre->nom }} {{ $souscription->membre->prenom }}</td>
                    <td>{{ $souscription->tontine->nom }}</td>
                    <td>{{ \Carbon\Carbon::parse($souscription->date_souscription)->format('d/m/Y') }}</td>
                    <td>{{ $souscription->mise_personnalisee ?? '-' }}</td>
                    <td>{{ ucfirst($souscription->statut) }}</td>
                    <td class="text-center">
                        <a href="{{ route('souscriptions.edit', $souscription->id) }}" class="btn btn-sm btn-warning">
                            ✏️ Modifier
                        </a>

                        <form action="{{ route('souscriptions.destroy', $souscription->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">🗑️ Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@stop
