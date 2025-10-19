@extends('adminlte::page')

@section('content')
<div class="container">
    <h2>Modifier le membre : {{ $membre->nom }} {{ $membre->prenom }}</h2>

    <form action="{{ route('membres.update', $membre) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="nom">Nom</label>
                <input type="text" name="nom" class="form-control" value="{{ old('nom', $membre->nom) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $membre->prenom) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="date_naissance">Date de naissance</label>
                <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance', $membre->date_naissance) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="lieu_naissance">Lieu de naissance</label>
                <input type="text" name="lieu_naissance" class="form-control" value="{{ old('lieu_naissance', $membre->lieu_naissance) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="contact1">Contact 1</label>
                <input type="text" name="contact1" class="form-control" value="{{ old('contact1', $membre->contact1) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="contact2">Contact 2</label>
                <input type="text" name="contact2" class="form-control" value="{{ old('contact2', $membre->contact2) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="email">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $membre->email) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="photo">Photo</label>
                <input type="file" name="photo" class="form-control">
                @if ($membre->photo)
                    <img src="{{ asset('storage/' . $membre->photo) }}" alt="Photo actuelle" class="img-thumbnail mt-2" style="max-height: 120px;">
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <label for="type_piece">Type de pièce</label>
                <input type="text" name="type_piece" class="form-control" value="{{ old('type_piece', $membre->type_piece) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="numero_piece">Numéro de pièce</label>
                <input type="text" name="numero_piece" class="form-control" value="{{ old('numero_piece', $membre->numero_piece) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="date_prod_piece">Date de délivrance</label>
                <input type="date" name="date_prod_piece" class="form-control" value="{{ old('date_prod_piece', $membre->date_prod_piece) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="date_expi_piece">Date d'expiration</label>
                <input type="date" name="date_expi_piece" class="form-control" value="{{ old('date_expi_piece', $membre->date_expi_piece) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="parents">Parents</label>
                <textarea name="parents" class="form-control">{{ old('parents', $membre->parents) }}</textarea>
            </div>
            <div class="col-md-6 mb-3">
                <label for="ayants_droit">Ayants droit</label>
                <textarea name="ayants_droit" class="form-control">{{ old('ayants_droit', $membre->ayants_droit) }}</textarea>
            </div>

            <div class="col-md-6 mb-3">
                <label for="quartier_id">Quartier</label>
                <select name="quartier_id" class="form-control">
                    @foreach ($quartiers as $quartier)
                        <option value="{{ $quartier->id }}" {{ $membre->quartier_id == $quartier->id ? 'selected' : '' }}>{{ $quartier->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="compte_comptable_id">Compte comptable</label>
                <select name="compte_comptable_id" class="form-control">
                    @foreach ($comptes as $compte)
                        <option value="{{ $compte->id }}" {{ $membre->compte_comptable_id == $compte->id ? 'selected' : '' }}>
                            {{ $compte->code }} - {{ $compte->libelle }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label for="profession">Profession</label>
                <input type="text" name="profession" class="form-control" value="{{ old('profession', $membre->profession) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="domicile_statut">Statut du domicile</label>
                <input type="text" name="domicile_statut" class="form-control" value="{{ old('domicile_statut', $membre->domicile_statut) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="duree_domicile">Durée de résidence</label>
                <input type="text" name="duree_domicile" class="form-control" value="{{ old('duree_domicile', $membre->duree_domicile) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="categorie_age">Catégorie d'âge</label>
                <input type="text" name="categorie_age" class="form-control" value="{{ old('categorie_age', $membre->categorie_age) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="sexe">Sexe</label>
                <select name="sexe" class="form-control">
                    <option value="M" {{ $membre->sexe == 'M' ? 'selected' : '' }}>Masculin</option>
                    <option value="F" {{ $membre->sexe == 'F' ? 'selected' : '' }}>Féminin</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="civilite">Civilité</label>
                <input type="text" name="civilite" class="form-control" value="{{ old('civilite', $membre->civilite) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label for="situation_matrimoniale">Situation matrimoniale</label>
                <input type="text" name="situation_matrimoniale" class="form-control" value="{{ old('situation_matrimoniale', $membre->situation_matrimoniale) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="nom_epoux_se">Nom du conjoint(e)</label>
                <input type="text" name="nom_epoux_se" class="form-control" value="{{ old('nom_epoux_se', $membre->nom_epoux_se) }}">
            </div>
        </div>

        <hr>
        <h5>Héritiers</h5>
        <div class="row">
            @for ($i = 1; $i <= 5; $i++)
                <div class="col-md-6 mb-3">
                    <label for="heritier{{ $i }}">Héritier {{ $i }}</label>
                    <input type="text" name="heritier{{ $i }}" class="form-control" value="{{ old('heritier'.$i, $membre->{'heritier'.$i}) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lien_parente{{ $i }}">Lien parenté {{ $i }}</label>
                    <input type="text" name="lien_parente{{ $i }}" class="form-control" value="{{ old('lien_parente'.$i, $membre->{'lien_parente'.$i}) }}">
                </div>
            @endfor
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
