@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Détails du membre : {{ $membre->nom }} {{ $membre->prenom }}</h2>

    <div class="row">
        <div class="col-md-4">
            @if ($membre->photo)
                <img src="{{ asset('storage/' . $membre->photo) }}" alt="Photo de {{ $membre->nom }}" class="img-fluid img-thumbnail mb-3">
            @else
                <p><em>Pas de photo disponible</em></p>
            @endif
        </div>

        <div class="col-md-8">
            <table class="table table-bordered">
                <tbody>
                    <tr><th>Nom</th><td>{{ $membre->nom }}</td></tr>
                    <tr><th>Prénom</th><td>{{ $membre->prenom }}</td></tr>
                    <tr><th>Date de naissance</th><td>{{ $membre->date_naissance }}</td></tr>
                    <tr><th>Lieu de naissance</th><td>{{ $membre->lieu_naissance }}</td></tr>
                    <tr><th>Contact 1</th><td>{{ $membre->contact1 }}</td></tr>
                    <tr><th>Contact 2</th><td>{{ $membre->contact2 }}</td></tr>
                    <tr><th>Email</th><td>{{ $membre->email }}</td></tr>
                    <tr><th>Type de pièce</th><td>{{ $membre->type_piece }}</td></tr>
                    <tr><th>Numéro de pièce</th><td>{{ $membre->numero_piece }}</td></tr>
                    <tr><th>Date délivrance</th><td>{{ $membre->date_prod_piece }}</td></tr>
                    <tr><th>Date expiration</th><td>{{ $membre->date_expi_piece }}</td></tr>
                    <tr><th>Parents</th><td>{{ $membre->parents }}</td></tr>
                    <tr><th>Ayants droit</th><td>{{ $membre->ayants_droit }}</td></tr>
                    <tr><th>Quartier</th><td>{{ $membre->quartier->nom ?? '-' }}</td></tr>
                    <tr><th>Compte comptable</th><td>{{ $membre->compteComptable->code ?? '-' }} - {{ $membre->compteComptable->libelle ?? '' }}</td></tr>
                    <tr><th>Profession</th><td>{{ $membre->profession }}</td></tr>
                    <tr><th>Statut du domicile</th><td>{{ $membre->domicile_statut }}</td></tr>
                    <tr><th>Durée de résidence</th><td>{{ $membre->duree_domicile }}</td></tr>
                    <tr><th>Catégorie d'âge</th><td>{{ $membre->categorie_age }}</td></tr>
                    <tr><th>Sexe</th><td>{{ $membre->sexe }}</td></tr>
                    <tr><th>Civilité</th><td>{{ $membre->civilite }}</td></tr>
                    <tr><th>Situation matrimoniale</th><td>{{ $membre->situation_matrimoniale }}</td></tr>
                    <tr><th>Nom du conjoint(e)</th><td>{{ $membre->nom_epoux_se }}</td></tr>

                    @for ($i = 1; $i <= 5; $i++)
                    <tr>
                        <th>Héritier {{ $i }}</th>
                        <td>{{ $membre->{'heritier'.$i} }}</td>
                    </tr>
                    <tr>
                        <th>Lien parenté {{ $i }}</th>
                        <td>{{ $membre->{'lien_parente'.$i} }}</td>
                    </tr>
                    @endfor
                </tbody>
            </table>

            <a href="{{ route('membres.index') }}" class="btn btn-secondary">Retour à la liste</a>
            <a href="{{ route('membres.edit', $membre) }}" class="btn btn-primary">Modifier</a>
        </div>
    </div>
</div>
@endsection
