@extends('adminlte::page')

@section('content')
<div class="container">
    <h2 class="mb-4">Ajouter un Membre</h2>

    <form id="membreWizardForm" method="POST" enctype="multipart/form-data" data-url="{{ route('membres.store') }}">
        @csrf
        <div id="wizard">
            <h3>Identité</h3>
            <fieldset>
                <div class="mb-3">
                    <label>Nom</label>
                    <input type="text" name="nom" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Prénom</label>
                    <input type="text" name="prenom" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Lieu de naissance</label>
                    <input type="text" name="lieu_naissance" class="form-control">
                </div>
            </fieldset>

            <h3>Contacts</h3>
            <fieldset>
                <div class="mb-3">
                    <label>Contact 1</label>
                    <input type="text" name="contact1" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Contact 2</label>
                    <input type="text" name="contact2" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
            </fieldset>

            <h3>Pièce</h3>
            <fieldset>
                <div class="mb-3">
                    <label>Type de pièce</label>
                    <input type="text" name="type_piece" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Numéro de pièce</label>
                    <input type="text" name="numero_piece" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Date de production</label>
                    <input type="date" name="date_prod_piece" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Date d'expiration</label>
                    <input type="date" name="date_expi_piece" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Photo</label>
                    <input type="file" name="photo" class="form-control">
                </div>
            </fieldset>

            <h3>Famille</h3>
            <fieldset>
                <div class="mb-3">
                    <label>Parents</label>
                    <textarea name="parents" class="form-control"></textarea>
                </div>
                <div class="mb-3">
                    <label>Ayants droit</label>
                    <textarea name="ayants_droit" class="form-control"></textarea>
                </div>
            </fieldset>

            <h3>Héritiers</h3>
            <fieldset>
                @for ($i = 1; $i <= 5; $i++)
                    <div class="row">
                        <div class="col-md-6">
                            <label>Héritier {{ $i }}</label>
                            <input type="text" name="heritier{{ $i }}" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label>Lien de parenté {{ $i }}</label>
                            <input type="text" name="lien_parente{{ $i }}" class="form-control">
                        </div>
                    </div>
                @endfor
            </fieldset>

            <h3>Localisation</h3>
            <fieldset>
                <div class="mb-3">
                    <label>Quartier</label>
                    <select name="quartier_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($quartiers as $quartier)
                            <option value="{{ $quartier->id }}">{{ $quartier->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Compte comptable</label>
                    <select name="compte_comptable_id" class="form-control" required>
                        <option value="">-- Choisir --</option>
                        @foreach ($comptes as $compte)
                            <option value="{{ $compte->id }}">{{ $compte->code }} - {{ $compte->libelle }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Profession</label>
                    <input type="text" name="profession" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Statut du domicile</label>
                    <input type="text" name="domicile_statut" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Durée dans le domicile</label>
                    <input type="text" name="duree_domicile" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Catégorie d'âge</label>
                    <input type="text" name="categorie_age" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Sexe</label>
                    <select name="sexe" class="form-control">
                        <option value="">-- Choisir --</option>
                        <option value="M">Masculin</option>
                        <option value="F">Féminin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Civilité</label>
                    <input type="text" name="civilite" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Situation matrimoniale</label>
                    <input type="text" name="situation_matrimoniale" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Nom de l'époux(se)</label>
                    <input type="text" name="nom_epoux_se" class="form-control">
                </div>
            </fieldset>
        </div>
    </form>
</div>
@endsection

@section('scripts')
@vite('resources/js/app.js')
@endsection
