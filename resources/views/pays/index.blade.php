@extends('adminlte::page')

@section('title', 'Pays')

@section('content_header')
    <h1 class="text-success">🌍 Liste des Pays</h1>
@stop

@section('content')
    <a href="{{ route('pays.create') }}" class="btn btn-primary mb-3">➕ Ajouter un pays</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="bg-success text-white text-center">
            <tr>
                
                <th>Code</th>
                <th>Indicatif</th>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pays as $pay)
                <tr>
                    
                    <td>{{ $pay->code }}</td>
                    <td>{{ $pay->indicatif }}</td>
                    <td>{{ $pay->nom }}</td>
                    <td class="text-center">
                        <a href="{{ route('pays.edit', $pay) }}" class="btn btn-sm btn-warning">✏️</a>
                        <form action="{{ route('pays.destroy', $pay) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Confirmer la suppression ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
