@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Liste des années</h2>
    <a href="{{ route('annees.create') }}" class="btn btn-primary mb-2">Nouvelle année</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>Année</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($annees as $annee)
                <tr>
                    <td>{{ $annee->annee }}</td>
                    <td>
                        <a href="{{ route('annees.edit', $annee) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('annees.destroy', $annee) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button onclick="return confirm('Confirmer la suppression ?')" class="btn btn-sm btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
