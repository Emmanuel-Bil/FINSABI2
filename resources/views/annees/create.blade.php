@extends('adminlte::page')

@section('title', 'Nouvelle Année')

@section('content')
<div class="d-flex justify-content-center mt-5">
    <div class="card shadow rounded p-4" style="min-width: 350px; max-width: 500px; width: 100%;">
        <h4 class="text-center text-primary mb-4">➕ Nouvelle Année</h4>

        <form method="POST" action="{{ route('annees.store') }}">
            @csrf
            <div class="form-group">
                <label for="annee">Année</label>
                <input type="text" name="annee" class="form-control" placeholder="Ex : 2025" required>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn btn-success">✅ Enregistrer</button>
                <a href="{{ route('annees.index') }}" class="btn btn-secondary ml-2">↩️ Retour</a>
            </div>
        </form>
    </div>
</div>
@endsection
