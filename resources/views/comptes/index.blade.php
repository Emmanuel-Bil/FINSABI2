@extends('adminlte::page')

@section('title', 'Liste des Comptes')

@section('content_header')
    <h1>📄 Liste des Comptes</h1>
@stop

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="GET" class="form-inline mb-3">
    {{-- Filtre type de compte --}}
    <label for="type" class="mr-2">Filtrer par type :</label>
    <select name="type" id="type" class="form-control mr-3" onchange="this.form.submit()">
        <option value="">Tous</option>
        <option value="epargne" {{ request('type') === 'epargne' ? 'selected' : '' }}>Épargne</option>
        <option value="tontine" {{ request('type') === 'tontine' ? 'selected' : '' }}>Tontine</option>
    </select>

    {{-- Filtre catégorie membre --}}
    <label for="categorie" class="mr-2">Membre :</label>
    <select name="categorie" id="categorie" class="form-control mr-2" onchange="this.form.submit()">
        <option value="">Tous</option>
        <option value="physique" {{ request('categorie') === 'physique' ? 'selected' : '' }}>Physique</option>
        <option value="moral" {{ request('categorie') === 'moral' ? 'selected' : '' }}>Moral</option>
    </select>
</form>

<table class="table table-bordered table-striped">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Membre</th>
            <th>Type</th>
            <th>Numéro Compte</th>
            <th>Solde</th>
            <th>Compte Comptable</th>
           <!-- <th>Mise (si Tontine)</th>-->
           <!-- <th>Créé le</th>-->
        </tr>
    </thead>
    <tbody>
        @forelse($comptes as $index => $c)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>
                    @if($c->membre) {{-- cas physique --}}
                        👤 {{ $c->membre->nom }} {{ $c->membre->prenom }}
                    @elseif($c->membreMoral) {{-- cas moral --}}
                        🏢 {{ $c->membreMoral->raison_sociale }}
                    @else
                        <span class="text-danger">Membre introuvable</span>
                    @endif
                </td>
                <td>{{ ucfirst($c->type) }}</td>
                <td>{{ $c->numero_compte }}</td>
                <td>{{ number_format($c->solde, 0, ',', ' ') }} F</td>
                <td>{{ $c->compteComptable?->numero }} - {{ $c->compteComptable?->libelle }}</td>
                <!--td>
                    @if($c->type === 'tontine' && $c->tontine)
                        {{ number_format($c->tontine->mise, 0, ',', ' ') }} F
                    @else
                        /
                    @endif
                </td-->
                <!--td>{{ $c->created_at->format('d/m/Y') }}</td-->
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center text-muted">Aucun compte trouvé.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@stop
