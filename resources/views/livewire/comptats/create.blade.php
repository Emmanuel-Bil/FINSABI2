@extends('adminlte::page')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4 text-center text-primary">👤 Création d’un nouveau membre</h2>

    <form action="{{ route('membres.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row row-cols-1 row-cols-md-4 g-4">
            {{-- Colonne 1 --}}
            <div class="col">
                <div class="form-group mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="form-group mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Lieu de naissance</label>
                    <input type="text" name="lieu_naissance" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Contact 1</label>
                    <input type="text" name="contact1" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Contact 2</label>
                    <input type="text" name="contact2" class="form-control">
                </div>
            </div>

            {{-- Colonne 2 --}}
            <div class="col">
                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Type de pièce</label>
                    <input type="text" name="type_piece" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Numéro de pièce</label>
                    <input type="text" name="numero_piece" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Date de délivrance</label>
                    <input type="date" name="date_prod_piece" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Date d'expiration</label>
                    <input type="date" name="date_expi_piece" class="form-control">
                </div>
            </div>

            {{-- Colonne 3 --}}
            <div class="col">
                <div class="form-group mb-3">
                    <label>Parents</label>
                    <textarea name="parents" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label>Ayants droit</label>
                    <textarea name="ayants_droit" class="form-control" rows="2"></textarea>
                </div>
                <div class="form-group mb-3">
                    <label>Quartier</label>
                    <select name="quartier_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($quartiers as $quartier)
                            <option value="{{ $quartier->id }}">{{ $quartier->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label>Compte comptable</label>
                    <select name="compte_comptable_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($comptes as $compte)
                            <option value="{{ $compte->id }}">{{ $compte->code }} - {{ $compte->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label>Profession</label>
                    <input type="text" name="profession" class="form-control">
                </div>
            </div>

            {{-- Colonne 4 --}}
            <div class="col">
                <div class="form-group mb-3">
                    <label>Statut du domicile</label>
                    <input type="text" name="domicile_statut" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Durée de résidence</label>
                    <input type="text" name="duree_domicile" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Catégorie d'âge</label>
                    <input type="text" name="categorie_age" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Sexe</label>
                    <select name="sexe" class="form-control">
                        <option value="">-- Choisir --</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="form-group mb-3">
                    <label>Civilité</label>
                    <input type="text" name="civilite" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Situation matrimoniale</label>
                    <input type="text" name="situation_matrimoniale" class="form-control">
                </div>
                <div class="form-group mb-3">
                    <label>Nom du conjoint(e)</label>
                    <input type="text" name="nom_epoux_se" class="form-control">
                </div>
            </div>
        </div>

        {{-- Héritiers --}}
        <hr class="my-4">
        <h5 class="text-primary">🧬 Héritiers</h5>
        <div class="row">
            @for ($i = 1; $i <= 5; $i++)
                <div class="col-md-6 mb-3">
                    <label>Héritier {{ $i }}</label>
                    <input type="text" name="heritier{{ $i }}" class="form-control">
                </div>
                <div class="col-md-6 mb-3">
                    <label>Lien parenté {{ $i }}</label>
                    <input type="text" name="lien_parente{{ $i }}" class="form-control">
                </div>
            @endfor
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-lg btn-primary px-5">💾 Enregistrer</button>
        </div>
    </form>
</div>
@endsection
